{{-- <?php
$html = '<div class="suggestion-grid">';
    $i = 0;
    foreach($productDataFilter as $result){
        $productroute = route('productdetails',['id'=>Helper::encodeUrl($result->id)]);
        $product_name = $result->product_name;
        $html .= '<div class="suggestion-item" data-index="'.$i.'">
                    <a href="'.$productroute.'">
                        <div class="suggestion-title">'.ucwords($product_name).'</div>
                    </a>
                </div>';
        $i++;
    }
$html .= '</div>';
echo $html;
?> --}}

<?php
$html = '<div class="suggestion-grid">';
$i = 0;
foreach($productDataFilter as $result){
    $productroute = route('productdetails',['id'=>Helper::encodeUrl($result->id)]);
    
    $product_name = $result->product_name; $image_not_found = 'Image not available';


    $image = asset('uploads/product/default.png'); // Default
    if (!empty($result->get_product_images) && $result->get_product_images->count() > 0) {
        $firstImage = $result->get_product_images->first();
        if ($firstImage && $firstImage->image && file_exists(public_path('uploads/product/' . $firstImage->image))) {
            $image = asset('uploads/product/' . $firstImage->image);
        }
    }

    $price = '';
    $offerBadge = '';
    if (!empty($result->get_product_variants) && $result->get_product_variants->count() > 0) {
        $variant = $result->get_product_variants->first();
        $original_price = $variant->variant_price;
        $final_price = $original_price;

        if ($result->bogo_status) {
            $offerBadge = '<span class="offer" style="position: absolute; top: 6px; left: 6px; right: auto; width: auto; z-index: 2; font-size: 11px; padding: 2px 8px;">BOGO</span>';
        } elseif ($result->offer_status && !$result->bogo_status) {
            if ($result->offer_type === 'flat') {
                if ($original_price > $result->discount_amount) {
                    $final_price = max(0, $original_price - $result->discount_amount);
                }
            } elseif ($result->offer_type === 'percentage') {
                $final_price = max(0, $original_price - ($original_price * $result->discount_amount / 100));
            }

            if ($result->offer_type !== 'flat' || $original_price > $result->discount_amount) {
                $offerText = $result->offer_type === 'flat'
                    ? 'Flat ' . intval($result->discount_amount) . ' ' . $settings->currency_symbol . ' Off'
                    : intval($result->discount_amount) . '% Off';
                $offerBadge = '<span class="offer" style="position: absolute; top: 6px; left: 6px; right: auto; width: auto; z-index: 2; font-size: 11px; padding: 2px 8px;">' . $offerText . '</span>';
            }
        }

        if ($final_price < $original_price) {
            $price = '<div class="suggestion-price">
                        <span style="font-weight: bold;">' . $settings->currency_symbol . number_format($final_price, 2) . '</span>
                        <span style="text-decoration: line-through; color: #888; font-size: 0.85em; margin-left: 5px;">' . $settings->currency_symbol . number_format($original_price, 2) . '</span>
                      </div>';
        } else {
            $price = '<div class="suggestion-price"><span style="font-weight: bold;">' . $settings->currency_symbol . number_format($original_price, 2) . '</span></div>';
        }
    }
    
    $html .= '<div class="suggestion-item" data-index="'.$i.'" style="position: relative;">
                <a href="'.$productroute.'">
                    '.$offerBadge.'
                    <div class="suggestion-img" style="margin-top: 24px;">
                        <img src="'.$image.'" alt="'.ucwords($product_name).'" />
                    </div>
                    <div class="suggestion-title">'.ucwords($product_name).'</div>
                    '.$price.'
                </a>
              </div>';
    $i++;
}
$html .= '</div>';

$html .= '<div class="suggestion-button-wrapper" style="text-align: center; margin-top: 20px;margin-bottom:20px;">
          <a href="' . route('products') . '?search=' . urlencode($keyword) . '" class="solid-button fw-bold" style="font-size:0.9rem;padding: 10px 20px;">
                Show all ' . $productCount . ' products
            </a>
          </div>';


echo $html;
?>
