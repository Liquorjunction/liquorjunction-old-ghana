<?php

namespace App\Http\Controllers\Dashboard;

use App\Http\Controllers\Controller;
use App\Models\Label;
use App\Models\Categories;
use App\Models\Country;
use App\Models\SubCategories;
use App\Models\Product;
use App\Models\PromotedProduct;
use App\Models\StoreDetails;
use App\Models\Setting;
use App\Models\StoreTimingWeek;
use Auth;
use File;
use Illuminate\Config;
use Helper;
use Illuminate\Http\Request;
use Redirect;
use DB;
use Session;
use Alert;
use Yajra\Datatables\Datatables;
use Illuminate\Validation\Rule;
use Illuminate\Support\Facades\Validator;

class StoreController extends Controller
{
    //
    public function index()
    {
        // echo "string";exit();
        // $supplier_id = auth()->guard('main_user')->user()->id;
        // $font_icon = DB::table('font_icon')->where('status',1)->get();
        // $productData = DB::table('product')->where('supplier_id',$supplier_id)->where('status',1)->get();
        // echo "<pre>";print_r($productData->toArray());exit();
        return view("dashboard.store.list");
    }

    public function getAllowedCountriesConfig()
    {
        $allowedCountries = Country::where('status', 1)->get();
        if ($allowedCountries->isEmpty()) {
            $allowedCountries = Country::where('status', '!=', 2)->get();
        }

        $allowedCountryCodes = $allowedCountries->pluck('shortname')->map(function($code) {
            return strtolower(trim($code));
        })->filter()->unique()->values()->toArray();

        $allowedCountryNames = $allowedCountries->pluck('name')->map(function($name) {
            return trim($name);
        })->filter()->unique()->values()->toArray();

        $countryDisplayNames = !empty($allowedCountryNames) ? implode(', ', $allowedCountryNames) : 'Ghana, India';

        return [
            'allowedCountryCodes' => $allowedCountryCodes,
            'allowedCountryNames' => $allowedCountryNames,
            'countryDisplayNames' => $countryDisplayNames,
        ];
    }

    public function create()
    {
        $categories = Categories::where('status', 1)->orderby('title', 'ASC')->get();
        $countryData = Country::where('status', 1)->orderBy('phonecode', 'ASC')->get();
        if ($countryData->isEmpty()) {
            $countryData = Country::where('status', '!=', 2)->orderBy('phonecode', 'ASC')->get();
        }
        $settings = Setting::find(1);
        $countryConfig = $this->getAllowedCountriesConfig();
        $allowedCountryCodes = $countryConfig['allowedCountryCodes'];
        $allowedCountryNames = $countryConfig['allowedCountryNames'];
        $countryDisplayNames = $countryConfig['countryDisplayNames'];

        return view("dashboard.store.create", compact(
            'categories',
            'settings',
            'countryData',
            'allowedCountryCodes',
            'allowedCountryNames',
            'countryDisplayNames'
        ));
    }

    public function get_formatted_address(Request $request)
    {
        $apiKey = env('GOOGLE_MAPS_API_KEY', 'AIzaSyBwrXHtZoJ6y048ZwDBPrzgoKH0nmHHJLI');
        $content = file_get_contents("https://maps.googleapis.com/maps/api/geocode/json?latlng=" . $request->latitude . "," . $request->longitude . "&sensor=false&key=" . $apiKey);
        $content = json_decode($content, true);
       // echo "<pre>";print_r($content);exit();

        
        return $content['results'][0]['formatted_address'];
    }

    public function checkCountryServiceability(Request $request)
    {
        $countryConfig = $this->getAllowedCountriesConfig();
        $allowedCodes = array_map('strtoupper', $countryConfig['allowedCountryCodes']);
        $allowedNames = $countryConfig['allowedCountryNames'];
        $allowedNamesStr = $countryConfig['countryDisplayNames'];

        // 1. Check if country_code was submitted by map
        $countryCode = strtoupper(trim($request->country_code ?? ''));
        if (!empty($countryCode)) {
            if (!in_array($countryCode, $allowedCodes)) {
                $countryName = $request->country ?: $countryCode;
                return "Store cannot be added in {$countryName}. Stores can only be added in: {$allowedNamesStr}.";
            }
            return null;
        }

        // 2. Check if address text explicitly contains any of the allowed country names
        $address = trim($request->address ?? '');
        if (!empty($address)) {
            foreach ($allowedNames as $name) {
                if (stripos($address, $name) !== false) {
                    return null;
                }
            }
        }

        // 3. Fallback: Reverse geocode via coordinates if available
        if (!empty($request->property_latitude) && !empty($request->property_longitude)) {
            try {
                $apiKey = env('GOOGLE_MAPS_API_KEY', 'AIzaSyBwrXHtZoJ6y048ZwDBPrzgoKH0nmHHJLI');
                $url = "https://maps.googleapis.com/maps/api/geocode/json?latlng=" . $request->property_latitude . "," . $request->property_longitude . "&key=" . $apiKey;
                $res = @file_get_contents($url);
                if ($res) {
                    $json = json_decode($res, true);
                    if (!empty($json['results'])) {
                        foreach ($json['results'] as $result) {
                            if (!empty($result['address_components'])) {
                                foreach ($result['address_components'] as $comp) {
                                    if (in_array('country', $comp['types'])) {
                                        $detectedCode = strtoupper(trim($comp['short_name']));
                                        $detectedName = trim($comp['long_name']);
                                        if (!in_array($detectedCode, $allowedCodes)) {
                                            return "Store cannot be added in {$detectedName}. Stores can only be added in: {$allowedNamesStr}.";
                                        }
                                        return null;
                                    }
                                }
                            }
                        }
                    }
                }
            } catch (\Throwable $e) {
                // Ignore network errors in offline/sandbox mode
            }
        }

        if (!empty($address)) {
            return "Store cannot be added in this country. Stores can only be added in: {$allowedNamesStr}.";
        }

        return null;
    }

    public function store(Request $request)
    {
        // echo "<pre>";print_r($request->toArray());exit();
        //   $this->validateRequest();
        $validator =Validator::make($request->all(), [
            'store_name' => 'required|max:60',
            'address' => 'required',
            'contact_number' => 'required|regex:/^[0-9]{8,15}$/',
            'email' => 'nullable|email|max:150'
        ],
        [            
            'store_name.max'=> "The store name should not be greater than 60 characters.",
            'contact_number.required' => "Phone number field is required",            
            'contact_number.digits_between' => "Phone number field should appear 8 to 15 digits",
            'email.required' => "Store email field is required",
            'email.email' => "Please enter a valid email address"
        ]
    ); 
    if ($validator->fails()) {
        return response()->json($validator->errors(), 422);
    }

    $countryError = $this->checkCountryServiceability($request);
    if ($countryError) {
        return response()->json([
            'address' => [$countryError]
        ], 422);
    }

          $uniqid = uniqid();
          $storeDetails = new StoreDetails();
          $storeDetails->uniqid = $uniqid;
          $storeDetails->sub_admin_type = Auth::user()->user_type;
          $storeDetails->sub_admin_id = Auth::user()->id;
          $storeDetails->store_name = $request->store_name;
          $storeDetails->address = $request->address;
          $storeDetails->country = $request->country ?? '';
          $storeDetails->phone_code = $request->phone_code;
          $storeDetails->contact_number = $request->contact_number;
          $storeDetails->email = $request->email;
          $storeDetails->latitude = $request->property_latitude ?? '';
          $storeDetails->longitude = $request->property_longitude ?? '';
          $storeDetails->status = 1;
          $storeDetails->save();
       
            //dd('sdf');
            //  $week_days= DB::table('week_list')->pluck('week_name');
            //        dd($week_days);
        

          $mondayTiming = new StoreTimingWeek();
          $mondayTiming->store_id = $storeDetails->id;
          $mondayTiming->week_id = 1;
          $mondayTiming->start_time = isset($request->monday_opening_time) ? $request->monday_opening_time : '00:00';
          $mondayTiming->end_time = isset($request->monday_close_time) ? $request->monday_close_time : '00:00';
          $mondayTiming->status = 1;

          $mondayTiming->save();

          $tuesdayTiming = new StoreTimingWeek();
          $tuesdayTiming->store_id = $storeDetails->id;
          $tuesdayTiming->week_id = 2;
          $tuesdayTiming->start_time = isset($request->tuesday_opening_time) ? $request->tuesday_opening_time : '00:00';
          $tuesdayTiming->end_time = isset($request->tuesday_close_time) ? $request->tuesday_close_time : '00:00';
          $tuesdayTiming->status = 1;

          $tuesdayTiming->save();

          $wednesdayTiming = new StoreTimingWeek();
          $wednesdayTiming->store_id = $storeDetails->id;
          $wednesdayTiming->week_id = 3;
          $wednesdayTiming->start_time = isset($request->wednesday_opening_time) ? $request->wednesday_opening_time : '00:00';
          $wednesdayTiming->end_time = isset($request->wednesday_close_time) ? $request->wednesday_close_time : '00:00';
          $wednesdayTiming->status = 1;

          $wednesdayTiming->save();

          $thursdayTiming = new StoreTimingWeek();
          $thursdayTiming->store_id = $storeDetails->id;
          $thursdayTiming->week_id = 4;
          $thursdayTiming->start_time = isset($request->thursday_opening_time) ? $request->thursday_opening_time : '00:00';
          $thursdayTiming->end_time = isset($request->thursday_close_time) ? $request->thursday_close_time : '00:00';
          $thursdayTiming->status = 1;

          $thursdayTiming->save();

          $fridayTiming = new StoreTimingWeek();
          $fridayTiming->store_id = $storeDetails->id;
          $fridayTiming->week_id = 5;
          $fridayTiming->start_time = isset($request->friday_opening_time) ? $request->friday_opening_time : '00:00';
          $fridayTiming->end_time = isset($request->friday_close_time) ? $request->friday_close_time : '00:00';
          $fridayTiming->status = 1;

          $fridayTiming->save();

          $saturdayTiming = new StoreTimingWeek();
          $saturdayTiming->store_id = $storeDetails->id;
          $saturdayTiming->week_id = 6;
          $saturdayTiming->start_time = isset($request->saturday_opening_time) ? $request->saturday_opening_time : '00:00';
          $saturdayTiming->end_time = isset($request->saturday_close_time) ? $request->saturday_close_time : '00:00';
          $saturdayTiming->status = 1;

          $saturdayTiming->save();

          $sundayTiming = new StoreTimingWeek();
          $sundayTiming->store_id = $storeDetails->id;
          $sundayTiming->week_id = 7;
          $sundayTiming->start_time = isset($request->sunday_opening_time) ? $request->sunday_opening_time : '00:00';
          $sundayTiming->end_time = isset($request->sunday_close_time) ? $request->sunday_close_time : '00:00';
          $sundayTiming->status = 1;

          $sundayTiming->save();

        //   Alert::success('Success', __('Store create successfully.'));

          return redirect()->route('store')->with('success', 'Store create successfully.');
        // Alert::success('Success', __('Store create successfully.'));
        return response()->json(['success' => 'true']);


    }

    public function validateRequest($id="")
    {
        if($id !="")
        {
            $validateData =request()->validate([
                'store_name' => 'required|max:60',
                'address' => 'required',
                'contact_number' => 'required|regex:/^[0-9]{8,15}$/',
                'email' => 'nullable|email|max:150'
            ],
            [
                'store_name.max'=> "The store name should not be greater than 60 characters.",
                'contact_number.required' => "Phone number field is required",            
                'contact_number.digits_between' => "Phone number field should appear 8 to 15 digits",
                'email.required' => "Store email field is required",
                'email.email' => "Please enter a valid email address"
            ]
        );
        }else{
            $validateData =request()->validate([
                'store_name' => 'required|max:60',
                'address' => 'required',
                'contact_number' => 'required|regex:/^[0-9]{8,15}$/',
                'email' => 'nullable|email|max:150'
            ],
            [
                'store_name.max'=> "The store name should not be greater than 60 characters.",
                'contact_number.required' => "Phone number field is required",            
                'contact_number.digits_between' => "Phone number field should appear 8 to 15 digits",
                'email.required' => "Store email field is required",
                'email.email' => "Please enter a valid email address"
            ]
        );            
        }
        return $validateData;
    }

    public function edit($id)
    {
        $store_id = $id;

        $StoreDetails = DB::table('store_details')->where('id', $store_id)->first();
        $countryData = Country::where('status', 1)->orderBy('phonecode', 'ASC')->get();
        if ($countryData->isEmpty()) {
            $countryData = Country::where('status', '!=', 2)->orderBy('phonecode', 'ASC')->get();
        }
        $StoreTimingWeek = DB::table('store_timing_week')->leftjoin('week_list', 'week_list.id', '=', 'store_timing_week.week_id')->select('store_timing_week.*', 'week_list.name', 'week_list.week_name')->where('store_timing_week.store_id', $store_id)->get();
        $countryConfig = $this->getAllowedCountriesConfig();
        $allowedCountryCodes = $countryConfig['allowedCountryCodes'];
        $allowedCountryNames = $countryConfig['allowedCountryNames'];
        $countryDisplayNames = $countryConfig['countryDisplayNames'];

        return view('dashboard.store.edit', compact(
            'StoreDetails',
            'StoreTimingWeek',
            'countryData',
            'allowedCountryCodes',
            'allowedCountryNames',
            'countryDisplayNames'
        ));
    }

    public function update(Request $request,$id)
    {
        // echo "<pre>";print_r($request->toArray())yy;exit();
        $this->validateRequest($id);
        $countryError = $this->checkCountryServiceability($request);
        if ($countryError) {
            if ($request->ajax()) {
                return response()->json([
                    'address' => [$countryError]
                ], 422);
            }
            return redirect()->back()->withErrors(['address' => $countryError])->withInput();
        }
        $store_id = $id;
        $product = StoreDetails::where('id', $store_id)->update(array(
                
                'store_name' => $request->store_name,
                'address' => $request->address,
                'country' => $request->country ?? '',
                'phone_code' => $request->phone_code,
                'contact_number' => $request->contact_number,
                'email' => $request->email,
                'latitude' => $request->property_latitude ?? '',
                'longitude' => $request->property_longitude ?? '',
            ));
        $time = StoreTimingWeek::where('store_id', $store_id)->where('week_id',1)->update(array(
                'start_time' =>  isset($request->monday_opening_time) ? $request->monday_opening_time : '00:00',
                'end_time' =>  isset($request->monday_close_time) ? $request->monday_close_time : '00:00',
            ));

        $time = StoreTimingWeek::where('store_id', $store_id)->where('week_id',2)->update(array(
                'start_time' => isset($request->tuesday_opening_time) ? $request->tuesday_opening_time : '00:00',
                'end_time' => isset($request->tuesday_close_time) ? $request->tuesday_close_time : '00:00',
            ));

        $time = StoreTimingWeek::where('store_id', $store_id)->where('week_id',3)->update(array(
                'start_time' => isset($request->wednesday_opening_time) ? $request->wednesday_opening_time : '00:00',
                'end_time' => isset($request->wednesday_close_time) ? $request->wednesday_close_time : '00:00',
            ));

        $time = StoreTimingWeek::where('store_id', $store_id)->where('week_id',4)->update(array(
                'start_time' => isset($request->thursday_opening_time) ? $request->thursday_opening_time : '00:00',
                'end_time' => isset($request->thursday_close_time) ? $request->thursday_close_time : '00:00',
            ));

        $time = StoreTimingWeek::where('store_id', $store_id)->where('week_id',5)->update(array(
                'start_time' => isset($request->friday_opening_time) ? $request->friday_opening_time : '00:00',
                'end_time' => isset($request->friday_close_time) ? $request->friday_close_time : '00:00',
            ));

        $time = StoreTimingWeek::where('store_id', $store_id)->where('week_id',6)->update(array(
                'start_time' => isset($request->saturday_opening_time) ? $request->saturday_opening_time : '00:00',
                'end_time' => isset($request->saturday_close_time) ? $request->saturday_close_time : '00:00',
            ));

        $time = StoreTimingWeek::where('store_id', $store_id)->where('week_id',7)->update(array(
                'start_time' => isset($request->sunday_opening_time) ? $request->sunday_opening_time : '00:00',
                'end_time' => isset($request->sunday_close_time) ? $request->sunday_close_time : '00:00',
            ));

        return redirect()->route('store')->with('successMessage', 'Store updated successfully.');
    }

    public function show($id)
    {
        $store_id = $id;
        $StoreDetails = DB::table('store_details')->where('id',$store_id)->first();
        $StoreTimingWeek = DB::table('store_timing_week')->leftjoin('week_list','week_list.id','=','store_timing_week.week_id')->select('store_timing_week.*','week_list.name')->where('store_timing_week.store_id',$store_id)->get();

        // echo "<pre>";print_r($StoreTimingWeek);exit();

        return view('dashboard.store.show', compact('StoreDetails','StoreTimingWeek'));
    }

    public function wholesalerstoreUpdateAll(Request $request)
    {
        // echo "string";exit();
        if($request->ajax())
        {
            if ($request->ids != "") {
                $ids= explode(",", $request->ids);
                $status = $request->status;
               
                StoreDetails::wherein('id', $ids)->update(['status' => $status]);
               
                if($status == 2){
                    // Alert::success('Success', __('backend.Record_deleted_sucessfully'));
                    return response()->json(['success' => true,'msg'=>'Record(s) delete successfully']);
                  }else if($status == 0){
                    // Alert::success('Success', __('backend.Product_deactive_sucessfully'));
                   return response()->json(['success' => true,'msg'=>'Record(s) deactive successfully']);
                  }else{
                    // Alert::success('Success', __('backend.Product_active_sucessfully'));
                   return response()->json(['success' => true,'msg'=>'Record(s) active successfully']);
                  }
            }
            return response()->json(['success' => false,'msg'=>'Something went wrong!!']);
        }
    }

    public function status_active(Request $request){
        $store_id = $request->store_id;
         StoreDetails::where('id', $store_id)->update(['status' => 0]);

         Alert::success('Success', __('backend.Store_deactive_sucessfully'));
         return response()->json(['success' => 'true']);
    }

    public function status_inactive(Request $request){
        
        $store_id = $request->store_id;
         StoreDetails::where('id', $store_id)->update(['status' => 1]);
         
         Alert::success('Success', __('backend.Store_active_sucessfully'));
         return response()->json(['success' => 'true']);
    }

    public function anyData(Request $request)
    {   

        $draw = $request->get('draw');
        $start = $request->get("start");
        $rowperpage = $request->get("length");
        $columnIndex_arr = $request->get('order');
        $columnName_arr = $request->get('columns');
        $order_arr = $request->get('order');
        $search_arr = $request->get('search');
        $columnIndex = $columnIndex_arr[0]['column']; // Column index
        $columnName = $columnName_arr[$columnIndex]['data']; // Column name
        ///$supplier_id = auth()->guard('main_user')->user()->id;
        $columnSortOrder='';
        if (isset($order_arr[0]['dir']) && $order_arr[0]['dir']!="") {
            $columnSortOrder = $order_arr[0]['dir']; // asc or desc
        }
        $searchValue = $search_arr['value']; // Search value
        if ($columnIndex==0) {
            $sort='store_details.id';
        }elseif ($columnIndex==1) {
             $sort='store_details.store_name';
        }elseif ($columnIndex==2) {
             $sort='store_details.street_address';
        }else{
            $sort='store_details.id';
        }

        $sortBy='DESC';
        if ($columnSortOrder!="") {
            $sortBy=$columnSortOrder;
        }

        $totalAr = StoreDetails::where('status','!=',2);               
        if ($searchValue!="") {
            $totalAr = $totalAr->where(function ($query) use ($searchValue) {
                 $query->orWhere('store_details.store_name', 'like', '%' . $searchValue . '%');
                 $query->orWhere('store_details.address', 'like', '%' . $searchValue . '%');
                 $query->orWhere('store_details.phone_code', 'like', '%' . $searchValue . '%');
                 $query->orWhere('store_details.contact_number', 'like', '%' . $searchValue . '%');
            });
        }

        $totalRecords = $totalAr->get()->count();

         $totalAr = $totalAr->orderBy($sort,$sortBy)
            ->skip($start)
            ->take($rowperpage)
            ->get();
        // echo "<pre>";print_r($totalAr);exit();
        $data_arr=[];
        foreach ($totalAr as $key => $data) 
        {
            $categoryShow =  route('store.show',['id'=>$data->id]);
            $categpryEdit =  route('store.edit',['id'=>$data->id]);

            //  if ($data->status == 1) {
            //     $status = '<i class="fa fa-thumbs-up text-success inline status_active" title="Active" data-id="'.$data->id.'"></i>';
            // } else {
            //     $status = '<i class="fa fa-thumbs-down text-danger inline status_inactive" title="Deactive" data-id="'.$data->id.'"></i>';
            // }
             if ($data->status == 1) {
                $status = '<i class="fa fa-thumbs-up text-success inline status_active" title="Active" data-id="'.$data->id.'"></i>';
            } else {
                $status = '<i class="fa fa-thumbs-down text-danger inline status_inactive" title="Deactive" data-id="'.$data->id.'"></i>';
            }

            $phone_code = ($data->phone_code)?('+'.$data->phone_code.'  '.$data->contact_number):'';

            $options = '<a class="btn btn-sm show-eyes list box-shadow paddingset" href="'.$categoryShow.'" title="Show"> </a>';
            // $options = '<a class="btn btn-sm show-eyes list box-shadow paddingset show-category" data-id="'.$data->id.'" title="Show"> </a>';

            $options .= '<a class="btn btn-sm success paddingset" href="'.$categpryEdit.'" title="Edit"> <small><i class="material-icons">&#xe3c9;</i> </small> </a>';
            // $options .= '<a class="btn btn-sm success paddingset edit-category"  data-id="'.$data->id.'" title="Edit"> <small><i class="material-icons">&#xe3c9;</i> </small> </a>';
            $options .=  '<button class="btn btn-sm warning delete-school" title="Delete" data-id="'.$data->id.'" style="margin-left: -4px;"> <small><i class="material-icons">&#xe872;</i> </small> </button>';   

            $data_arr[] =array(
              "checkbox" => '<label class="ui-check m-a-0"> <input type="checkbox" name="ids[]" value="'.$data->id.'" class="has-value" onchange="checkChange();" data-id="'.$data->id.'"><i class="dark-white"></i> <input class="form-control row_no has-value" name="row_ids[]" type="hidden" value="'.$data->id.'"> </label>',
              "id" =>   isset($data->id) ? $data->id : '' ,
              "store_name" =>   isset($data->store_name) ? $data->store_name : '' ,              
              "street_address" =>   isset($data->address) ? $data->address : '' ,
              "contact_number" =>  isset($phone_code) ? $phone_code : '-',
              "status" =>   isset($status) ? $status : '' ,
              "options" => isset($options) ? $options : '' ,
            );
          
        }
        $response = array(
            "draw" => intval($draw),
            "iTotalRecords" => $totalRecords,
            "iTotalDisplayRecords" => $totalRecords,
            "aaData" => $data_arr
         );
        echo json_encode($response);

    }
}
