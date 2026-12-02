@extends('frontend.layouts.app')
@section('title',Helper::language('checkout_label'))
@section('content')
@include('sweetalert::alert')
<link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css" rel="stylesheet">

@php
    $allowedLocationsTree = \App\Services\AddressValidationService::getAllowedLocationsTree();
@endphp
<script>
    window.allowedServiceLocations = window.allowedServiceLocations || {!! json_encode($allowedLocationsTree) !!};
</script>

<style>
    .star {
        color: red;
    }

    .custom
    {
        max-width: 1500px !important;
    }

    .shipping-container {
        width: 435px;
        border: 1px solid #ddd;

        max-width: 100%;
        padding: 15px;
        box-sizing: border-box;
    }

    .shipping-option {
        margin-top: 10px;
        display: flex;
        justify-content: space-between; 
        align-items: center; 
        margin-bottom: -10px;

        /* margin-bottom: 10px; */
        flex-wrap: wrap; 
    }

    .shipping-option label {
        font-weight: bold;
        cursor: pointer;

        white-space: nowrap;
    }

    .shipping-option .price {
        font-weight: normal;

        white-space: nowrap; 
    }

    .shipping-option span {
        display: block;
        font-size: 0.9em; 

        word-wrap: break-word;
    }

    .transit-time {
        margin-left: 15px;  
        font-size: 0.8em; 

        flex-basis: 100%; 
        margin-top: 5px;
    }

    .ship-label
    {
        margin-left: 5px;
    }

    @media (max-width: 480px) {
        .shipping-container {
            width: 100%; 
            padding: 10px;
        }

        .shipping-option {
            flex-direction: column; 
            align-items: flex-start;
        }

        .shipping-option label {
            margin-bottom: 5px; 
        }

        .transit-time {
            font-size: 0.7em;
        }
    }


    .custom-checkbox-label {
    display: flex;
    align-items: center;
    gap: 4px;
    cursor: pointer;
    }

    .custom-checkbox-label input[type="checkbox"] {
    appearance: none;
    -webkit-appearance: none;
    width: 21px;
    height: 21px;
    border: 1px solid #858584;
    border-radius: 2px;
    position: relative;
    margin: 0;
    padding: 0;
    background-color: #fff;
    cursor: pointer;
    }

    .custom-checkbox-label input[type="checkbox"]:checked {
    background-color: #FBB516; 
    border-color: #000; 
    }

    .custom-checkbox-label input[type="checkbox"]:checked::before {
    content: "✔";
    position: absolute;
    top: -3px;
    bottom: -1px;
    left: 3px;
    font-size: 14px;
    /* color: #000; */
    color: #fff; 

    }

    .custom-checkbox-label .detail p {
    margin: 0;
    font-size: 16px;
    line-height: 20px;
    }

    .price-list li {
    margin-bottom: 6px;
    font-size: 16px;
    }

    .price-list .original {
        text-decoration: line-through;
        color: #a5a5a5;  
    }

     .price-list .cart-discount {
        color: #a5a5a5;  
    }

    .price-list .discounted {
        color: #28a745;
        font-weight: bold;
    }

    .delivery-display {
        color: #28a745;
        font-weight: bold;
    }

   /* Counter Container */
    .counters {
        position: relative;
        width: 100px;
        height: 36px;
        border-radius: 18px;
        background-color: rgb(36, 36, 36); 
        overflow: hidden;
        display: flex;
        align-items: center;
        justify-content: center;
        border: none;
    }

    .counters__input {
        border: none;
        width: 60px;
        height: 100%;
        text-align: center;
        color: rgb(251, 181, 22);
        font-size: 16px;
        font-weight: bold;
        background-color: transparent;
        pointer-events: none;
    }

    .counters__increment,
    .counters__decrement {
        position: absolute;
        width: 30px;
        height: 30px;
        top: 3px;
        border-radius: 50%;
        /* background-color: #dddddd; */
        background-color: rgb(36, 36, 36);
        display: flex;
        align-items: center;
        justify-content: center;
        transition: all 0.3s ease;
        cursor: pointer;
    }

    .counters__increment {
        right: 3px;
    }

    .counters__decrement {
        left: 3px;
    }

    .counters__increment svg,
    .counters__decrement svg {
        width: 20px;
        height: 20px;
    }

    .counters__increment svg path,
    .counters__decrement svg path {
        fill:  white;
        /* fill:  black; */
    }

    /* reward Points */
     .collapsible-header {
      font-weight: bold;
      cursor: pointer;
      color:  rgb(43, 43, 43);
      margin-bottom: 10px;
    }

    .collapsible-header:hover {
      text-decoration: underline;
    }

    .reward-container {
      max-width: 600px;
      border: 1px solid #ccc;
      padding: 20px;
      border-radius: 8px;
      display: none; 
    }

    .calculation-container
    {
        position: relative;
    }

    .calculation-container .remove-btn
    {
        position: absolute;
        right: 40px;
        top: 36px;
        background: rgb(251, 181, 22);
        color: rgb(36, 36, 36);
        cursor: pointer;
        width: 35%;
        font-weight: 400;
        font-size: 17px;
        line-height: 30px;
        align-items: center;
        transition: 0.4s;
    }

    .calculation-container .remove-btn:hover
    {
        background:  rgb(36, 36, 36);
        color: rgb(251, 181, 22);
    }

    .reward-boxes {
      display: flex;
      gap: 20px;
      margin-bottom: 15px;
    }

    .box {
      flex: 1;
      border: 1px solid #ccc;
      /* padding: 15px; */
      text-align: center;
      border-radius: 6px;
    }

    .box h2 {
      margin: 0;
      font-size: 24px;
      color: #333;
    }

    .box p {
      color: #777;
    }

    .input-row {
        display: flex;
        flex-direction: row;
        margin-top: 5px;
        gap: 5px;
        justify-content: flex-start;
    }

    #points
    {
        padding: 5px;
        width: 200px;
    }

    @media (max-width: 800px) {
        #points {
           width: 95px;
        }
    }

    .amount-display {
      margin-left: 10px;
      font-weight: bold;
      color:  #28a745;
      padding: 5px;
    }

    .clear-display{
      margin-left: 10px;
    }

    .reward-button {
    margin-top: 15px;
    background: rgb(251, 181, 22);
    color: rgb(36, 36, 36);
    cursor: pointer;
    width: 100%;
    font-weight: 400;
    font-size: 16px;
    line-height: 24px;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    text-transform: uppercase;
    padding: 12px 30px;
    transition: 0.4s;
    border-radius: 0px;
    border-width: initial;
    border-style: none;
    border-color: initial;
    border-image: initial;
    }

    .reward-button:hover {
      background:  rgb(36, 36, 36);
      color: rgb(251, 181, 22);
    }

    /* add items */
    .new-home .link-button {
    color: #fbb516;
    }


    .new-home .link-button:hover {
    color: rgb(36, 36, 36);
    }

    .new-home {
        display: flex;
        align-items: center;
        justify-content: space-between; /* optional: ensures even spacing */
        flex-wrap: wrap; /* optional: allows wrap on smaller screens */
        gap: 1rem; /* optional: space between form and link */
    }

    .link-button {
        margin-left: auto; /* pushes the link to the right */
        padding-bottom: 30px
    }

     /* Swal */
    .swal2-confirm {
        background: #fbb516 !important; 
        color: black !important;
        border: 1px solid #fbb516 !important;
    }

    .swal2-confirm:focus {
        outline: none !important; 
        /* box-shadow: 0 0 0 3px rgba(0, 0, 0, 0.5) !important;  */
        box-shadow:none !important; 
    }


    .swal-custom-confirm {
        background: #fbb516 !important; 
        color: black !important;
        border: 1px solid #fbb516 !important;
    }

    .swal-custom-confirm:focus {
        outline: none !important; 
        /* box-shadow: 0 0 0 3px rgba(0, 0, 0, 0.5) !important;  */
        box-shadow:none !important; 
    }

    .swal2-icon.swal2-success {
        border-color: black !important;
    }

    .swal2-icon.swal2-warning {
        border-color: #fbb516 !important;
    }

    .swal2-icon.swal2-success .swal2-success-ring {
        border: 4px solid #fbb516 !important;
    }

    .swal2-icon.swal2-success .swal2-success-line-tip,
    .swal2-icon.swal2-success .swal2-success-line-long {
        background-color: #fbb516 !important;
    }

    /* Alert box size */
    .swal-small-popup {
        width: 350px !important;
        padding: 1em !important;
    }

    .swal-small-popup .swal2-title {
        font-size: 1.2em !important;
    }

    .swal-small-popup .swal2-html-container {
        font-size: 1em !important;
    }

    .swal-small-popup .swal2-icon {
        width: 60px !important;
        height: 60px !important;
        font-size: 1.2em !important;
    }

    .swal-small-popup .swal2-icon .swal2-success-line-tip,
    .swal-small-popup .swal2-icon .swal2-success-line-long {
        height: 3px !important;
    }


    /* Coupon alert */
    .coupon-success-box {
        display: flex;
        align-items: center;
        background: #fff;
        border-radius: 10px;
        padding: 12px 16px;
        box-shadow: 0 0 10px rgba(0, 0, 0, 0.08);
        margin-top: 15px;
        position: relative;
        transition: all 0.3s ease;
    }

    .icon-circle {
        background-color: #007f3b;
        color: #fff;
        border-radius: 50%;
        width: 28px;
        height: 28px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 14px;
        flex-shrink: 0;
        padding: 0;
    }

    .checkmark-icon {
        font-weight: bold;
        line-height: 1;
        transform: translateX(-0.5px); 
    }

    .coupon-success-text {
        flex-grow: 1;
        margin-left: 10px;
    }

    .applied-code {
        font-weight: bold;
        margin-bottom: 2px;
    }
    
    .close-icon {
        cursor: pointer;
        font-size: 20px;
        color: #000;
        font-weight: bold;
        position: absolute;
        right: 12px;
        top: 8px;
    }

    /* reward popup */
   .reward-success-box {
        display: flex;
        align-items: center;
        background: #fff;
        border-radius: 10px;
        padding: 12px 16px;
        box-shadow: 0 0 10px rgba(0, 0, 0, 0.08);
        margin-top: 15px;
        position: relative;
        gap: 10px;
        transition: all 0.3s ease;
        }

    .reward-icon-circle {
        background-color: #007f3b;
        color: #fff;
        border-radius: 50%;
        width: 28px;
        height: 28px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 14px;
        /* line-height: 1; */
        flex-shrink: 0;
    }

    .reward-checkmark-icon {
        margin: 0;
        padding: 0;
        font-weight: bold;
        font-size: 14px;
        line-height: 1;
    }

    .reward-success-text {
        font-weight: 600;
        font-size: 16px;
        line-height: 1.2;
        display: flex;
        align-items: center;
    }

    /* Scrollable container for shipping addresses */
    .shipping-address-scroll-container {
        transition: max-height 0.4s ease;
    }

    .shipping-address-scroll-container.shipping-address-scrollable {
        max-height: 360px;
        overflow-y: auto;
        overflow-x: hidden;
        padding-right: 6px;
        padding-left: 2px;
        padding-top: 2px;
        padding-bottom: 14px;
        margin-bottom: 20px;
        border-bottom: 1px solid #dddddd;
        scroll-behavior: smooth;
        scrollbar-width: thin;
        scrollbar-color: #d4d4d8 #f5f5f5;
    }

    .shipping-address-scroll-container.shipping-address-scrollable::-webkit-scrollbar {
        width: 6px;
    }

    .shipping-address-scroll-container.shipping-address-scrollable::-webkit-scrollbar-track {
        background: #f5f5f5;
        border-radius: 6px;
    }

    .shipping-address-scroll-container.shipping-address-scrollable::-webkit-scrollbar-thumb {
        background: #d4d4d8;
        border-radius: 6px;
    }

    .shipping-address-scroll-container.shipping-address-scrollable::-webkit-scrollbar-thumb:hover {
        background: #94a3b8;
    }

    /* Smooth animated entrance for extra addresses */
    .extra-shipping-address.address-animated {
        animation: addressFadeSlideDown 0.35s cubic-bezier(0.16, 1, 0.3, 1) forwards;
    }

    @keyframes addressFadeSlideDown {
        0% {
            opacity: 0;
            transform: translateY(-12px);
        }
        100% {
            opacity: 1;
            transform: translateY(0);
        }
    }

    /* Subtle highlight pulse when focusing an invalid address */
    .address-group.address-highlight-pulse {
        animation: addressPulseGlow 1.2s ease-in-out;
        border-color: #fbb516 !important;
    }

    @keyframes addressPulseGlow {
        0% {
            box-shadow: 0 0 0 0 rgba(251, 181, 22, 0.7);
            border-color: #fbb516;
        }
        50% {
            box-shadow: 0 0 0 6px rgba(251, 181, 22, 0.25);
            border-color: #fbb516;
        }
        100% {
            box-shadow: 0 0 0 0 rgba(251, 181, 22, 0);
        }
    }

    .btn-card-action {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        width: 30px;
        height: 30px;
        border-radius: 50%;
        transition: all 0.2s ease;
        text-decoration: none;
        cursor: pointer;
        flex-shrink: 0;
    }
    .btn-card-edit {
        background: #f8f9fa;
        border: 1px solid #dee2e6;
        color: #495057;
    }
    .btn-card-edit:hover {
        background: #fbb516;
        border-color: #fbb516;
        color: #ffffff;
    }

    /* Unified Phone Input Group (Matches other clean phone fields) */
    .checkout-form .phone-number,
    #guestContactForm .phone-number {
        display: flex !important;
        align-items: stretch !important;
        width: 100% !important;
        position: relative !important;
        border: 1px solid rgba(180, 182, 184, 0.4) !important;
        border-radius: 11px !important;
        background: #ffffff !important;
        overflow: hidden !important;
        height: 50px !important;
        box-sizing: border-box !important;
        transition: border-color 0.2s ease, box-shadow 0.2s ease !important;
    }

    .checkout-form .phone-number:focus-within,
    #guestContactForm .phone-number:focus-within {
        border-color: #fbb516 !important;
        box-shadow: 0 0 0 0.15rem rgba(251, 181, 22, 0.25) !important;
    }

    .checkout-form .phone-number select.numbers,
    #guestContactForm .phone-number select.numbers,
    #guestContactForm #guest_phone_code {
        position: static !important;
        top: auto !important;
        left: auto !important;
        flex: 0 0 80px !important;
        width: 80px !important;
        max-width: 80px !important;
        min-width: 80px !important;
        height: 100% !important;
        line-height: 48px !important;
        border: none !important;
        border-right: 1px solid rgba(180, 182, 184, 0.4) !important;
        border-radius: 0 !important;
        background-color: #f8fafc !important;
        background-image: url("data:image/svg+xml,%3csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 16 16'%3e%3cpath fill='none' stroke='%23475569' stroke-linecap='round' stroke-linejoin='round' stroke-width='2' d='M2 5l6 6 6-6'/%3e%3c/svg%3e") !important;
        background-repeat: no-repeat !important;
        background-position: right 8px center !important;
        background-size: 10px 8px !important;
        padding: 0 20px 0 14px !important;
        font-size: 14px !important;
        font-weight: 500 !important;
        color: #1e293b !important;
        cursor: pointer !important;
        appearance: none !important;
        -webkit-appearance: none !important;
        box-shadow: none !important;
        outline: none !important;
    }

    .checkout-form .phone-number input,
    #guestContactForm .phone-number input#guest_phone {
        flex: 1 1 auto !important;
        width: auto !important;
        height: 100% !important;
        line-height: 48px !important;
        border: none !important;
        border-radius: 0 !important;
        background: transparent !important;
        padding: 0 18px !important;
        font-size: 14px !important;
        color: #302929 !important;
        box-shadow: none !important;
        outline: none !important;
    }

    .checkout-form .phone-number input:focus,
    #guestContactForm .phone-number input#guest_phone:focus {
        outline: none !important;
        box-shadow: none !important;
        border: none !important;
    }

    #guest_email_error, #guest_phone_error {
        display: block !important;
        margin-top: 5px !important;
        font-size: 13.5px !important;
    }

</style>
<div class="loader" id="loader"></div>
<div class="bread-crumb-block">
    <div class="container custom">
        <ul class="breadcrumb">
            <li class="breadcrumb-item"><a href="{{route('frontend.home')}}">{{@Helper::language('home')}}</a></li>
            <li class="breadcrumb-item active" aria-current="page"> {{@Helper::language('checkout_label')}}</li>
        </ul>
    </div>
</div>

<section class="checkout pt-20 pb-60">
    <div class="container custom">
        <div class="row">
            <div class="col-lg-12">
                <h2>{{@Helper::language('checkout_label')}}</h2>
                <div class="new-home">
                    <form class="purchase-option">
                        <div class="radio-group">
                            <input id="radioPurchaseOne" class="radioPurchase" type="radio" name="purchase_radio" checked value="1" data-class="online-main" />
                            <label for="radioPurchaseOne">{{@Helper::language('online_label_web')}}</label>
                        </div>
                        <div class="radio-group">
                            <input id="radioPurchaseTwo" value="2" class="radioPurchase" type="radio" name="purchase_radio" data-class="pickup-order-main" />
                            <label for="radioPurchaseTwo">{{@Helper::language('pickup_order')}}</label>
                        </div>
                    </form>

                    {{--  Add items--}}
                       <a href="{{ route('frontend.home') }}" class="link-button">{{@Helper::language('add_items')}}</a>
                </div>
            </div>
        </div>
        <?php
        // dd($userData);
        ?>
        <div class="online-main purchase-main">
            <div class="row">
                <div class="col-xl-4 col-md-6 checkout-col contact-information">
                    <h5 class="checkout-head">1. Shipping Address / Billing Address</h5>
                    @php
                        $isGuestUser = !empty($isGuest);
                    @endphp

                    @if($isGuestUser)
                        <!-- Guest Checkout Banner (Liquor Junction Theme) -->
                        <div class="guest-checkout-banner mb-4 p-3 d-flex align-items-center justify-content-between flex-wrap gap-2" 
                             style="background: #f8f8f8; border: 1px solid #e9ecef; border-left: 4px solid #fbb516; border-radius: 4px;">
                            <div class="d-flex align-items-center gap-3">
                                <div style="width: 36px; height: 36px; border-radius: 50%; background: #fbb516; color: #242424; display: flex; align-items: center; justify-content: center; font-size: 16px; flex-shrink: 0;">
                                    <i class="fa fa-user"></i>
                                </div>
                                <div>
                                    <div class="d-flex align-items-center gap-2">
                                        <span style="font-weight: 600; font-size: 14px; color: #242424;">Guest Checkout</span>
                                        <span class="text-muted" style="font-size: 12px;">• No password required</span>
                                    </div>
                                    <p class="mb-0 text-muted" style="font-size: 12px;">Proceeding as guest without an account</p>
                                </div>
                            </div>
                            <span class="badge" style="background: #242424; color: #fbb516; font-size: 11px; font-weight: 500; border-radius: 4px; padding: 5px 10px;">Guest Mode</span>
                        </div>
                    @endif

                    <!-- Contact Information Group -->
                    <div class="checkout-heading-flex-group mb-3">
                        <h5 class="mb-0">{{@Helper::language('contact_details_web')}}</h5>
                    </div>

                    @if($isGuestUser)
                        <!-- Inline Account Found Notification -->
                        <div id="email-exists-alert" class="alert d-none mb-3 p-2 px-3 rounded" style="background: #fff8e6; border: 1px solid #fde08b; color: #78350f;">
                            <div class="d-flex align-items-center justify-content-between flex-wrap gap-2">
                                <div class="d-flex align-items-center gap-2">
                                    <i class="fa fa-info-circle text-warning" style="font-size: 15px;"></i>
                                    <span style="font-size: 12.5px; font-weight: 600;">Account found! Log in for faster checkout.</span>
                                </div>
                                <button type="button" class="btn btn-sm" id="inline-login-btn" style="background: #242424; color: #fbb516; font-weight: 600; font-size: 11px; padding: 4px 12px; border-radius: 4px; border: none;">Log In</button>
                            </div>
                        </div>

                        <!-- Guest Contact Fields (Native Theme Form Controls) -->
                        <form class="checkout-form mb-4" id="guestContactForm">
                            <div class="form-group mb-3">
                                <label for="guest_email">{{ @Helper::language('email_label') }} <span class="text-red star">*</span></label>
                                <input type="email" name="guest_email" id="guest_email" placeholder="{{ @Helper::language('enter_email_place') }}" value="{{ session('guest_email', '') }}" required>
                                <span class="error red-text" id="guest_email_error"></span>
                            </div>

                            <div class="form-group has-validation mb-0">
                                <label for="guest_phone">{{ @Helper::language('phone_number') }} <span class="text-red star">*</span></label>
                                <div class="input-group phone-number">
                                    <select class="numbers" name="guest_phone_code" id="guest_phone_code">
                                        @if(isset($countryData) && count($countryData) > 0)
                                            @foreach($countryData as $c)
                                                <option value="{{ $c->phonecode }}" {{ $c->phonecode == (session('guest_phone_code') ?: '233') ? 'selected' : '' }}>+{{ $c->phonecode }}</option>
                                            @endforeach
                                        @else
                                            <option value="233" selected>+233</option>
                                        @endif
                                    </select>
                                    <input type="tel" name="guest_phone" id="guest_phone" placeholder="{{ @Helper::language('enter_phone_number_place') }}" value="{{ session('guest_phone', '') }}" maxlength="15" oninput="this.value = this.value.replace(/\D+/g, '')" required>
                                </div>
                                <span class="error red-text" id="guest_phone_error"></span>
                            </div>
                        </form>
                        <input type="hidden" name="userName" id="userName" value="{{ session('guest_name', 'Guest User') }}">
                        <input type="hidden" name="userPhone" id="userPhone" value="{{ session('guest_phone', '') }}">
                    @else
                        <p class="after-login">{{($userData->first_name).' '.($userData->last_name)}} | <a href="mailto:{{@$userData->email}}" class="border-button">{{@$userData->email}}</a></p>
                        <input type="hidden" name="userName" id="userName" value="{{ $userData->first_name }}">
                        <input type="hidden" name="userPhone" id="userPhone" value="{{ $userData->phone }}">
                    @endif

                    <!-- After Login Form -->
                    <div class="d-flex align-items-center justify-content-between mb-3 flex-wrap gap-2">
                        <h5 class="mb-0">Shipping Address</h5>
                        <div class="d-flex align-items-center gap-2">
                            @if(!$isGuestUser)
                            <a href="{{ route('my-address') }}" class="border-button me-2" style="font-size: 13px; text-transform: none; font-weight: 600;">Manage</a>
                            @endif
                            <a href="javascript:void(0)" class="add_new_address_div open-address-modal btn btn-sm btn-outline-dark d-inline-flex align-items-center gap-2 py-1 px-3 {{ ($isGuestUser && $UserAddressData->isNotEmpty()) ? 'd-none' : '' }}" data-type="shipping" data-action="add" data-is-checkout="1" style="font-size: 12.5px; font-weight: 600; border-radius: 20px;">
                                <i class="fa fa-plus-circle text-warning" style="font-size: 14px;"></i>
                                <span>Add New</span>
                            </a>
                        </div>
                    </div>
                    
                    <form class="checkout-form">
                        <div id="shippingAddressScrollContainer" class="shipping-address-scroll-container">
                            @include('frontend.checkout.partials.shipping-address-list', ['UserAddressData' => $UserAddressData, 'selectedId' => null])
                        </div>
                    </form>

                    @if($UserAddressData->count() > 3)
                        <div class="text-center my-3" id="shippingMoreAddressesWrapper">
                            <button type="button" 
                                    id="toggleMoreAddressesBtn" 
                                    onclick="showMoreShippingAddresses()" 
                                    class="btn btn-sm btn-outline-dark px-3 py-1 d-inline-flex align-items-center gap-2" 
                                    style="font-size: 12.5px; font-weight: 600; border-radius: 20px; transition: all 0.2s ease;">
                                <span id="toggleMoreAddressesText"><i class="fa fa-chevron-down me-1"></i> Show More</span>
                            </button>
                        </div>
                    @endif

                    <script>
                        window.isGuestClient = {{ $isGuestUser ? 'true' : 'false' }};
                        function showMoreShippingAddresses(animate = true) {
                            var wrapperEl = document.getElementById('shippingMoreAddressesWrapper');
                            if (wrapperEl) {
                                if (animate && window.jQuery) {
                                    $(wrapperEl).fadeOut(250);
                                } else {
                                    wrapperEl.style.display = 'none';
                                }
                            }

                            var scrollContainer = document.getElementById('shippingAddressScrollContainer');
                            if (scrollContainer) {
                                scrollContainer.classList.add('shipping-address-scrollable');
                            }

                            var extraItems = document.querySelectorAll('.extra-shipping-address');
                            extraItems.forEach(function(item, index) {
                                item.classList.remove('d-none');
                                if (animate) {
                                    item.style.animationDelay = (index * 60) + 'ms';
                                    item.classList.add('address-animated');
                                }
                            });
                        }

                        function scrollAddressIntoView(targetElement, scrollWindow = false) {
                            var targetEl = null;
                            if (targetElement) {
                                if (window.jQuery && targetElement instanceof window.jQuery) {
                                    targetEl = targetElement[0];
                                } else if (targetElement instanceof HTMLElement) {
                                    targetEl = targetElement;
                                } else if (typeof targetElement === 'string') {
                                    targetEl = document.querySelector(targetElement);
                                }
                            }
                            if (!targetEl) {
                                var checkedRadio = document.querySelector('input[name="address_radio"]:checked');
                                if (checkedRadio) {
                                    targetEl = checkedRadio.closest('.address-group');
                                }
                            }
                            if (!targetEl) return;

                            var container = document.getElementById('shippingAddressScrollContainer');
                            if (!container) return;

                            var wasHidden = false;
                            if (targetEl.classList.contains('extra-shipping-address') && targetEl.classList.contains('d-none')) {
                                wasHidden = true;
                                showMoreShippingAddresses(false);
                            } else if (!container.classList.contains('shipping-address-scrollable') && document.querySelectorAll('.extra-shipping-address').length > 0) {
                                container.classList.add('shipping-address-scrollable');
                            }

                            var doScroll = function() {
                                var containerRect = container.getBoundingClientRect();
                                var targetRect = targetEl.getBoundingClientRect();

                                var relativeTop = targetRect.top - containerRect.top;
                                var targetScrollTop = container.scrollTop + relativeTop - (container.clientHeight / 2) + (targetRect.height / 2);
                                var maxScroll = Math.max(0, container.scrollHeight - container.clientHeight);
                                targetScrollTop = Math.max(0, Math.min(targetScrollTop, maxScroll));

                                if (typeof container.scrollTo === 'function') {
                                    container.scrollTo({
                                        top: targetScrollTop,
                                        behavior: 'smooth'
                                    });
                                } else {
                                    container.scrollTop = targetScrollTop;
                                }

                                if (scrollWindow) {
                                    var containerTopDoc = 0;
                                    if (window.jQuery) {
                                        containerTopDoc = $(container).offset().top - 120;
                                        $('html, body').stop().animate({
                                            scrollTop: Math.max(0, containerTopDoc)
                                        }, 450);
                                    } else {
                                        containerTopDoc = container.getBoundingClientRect().top + window.pageYOffset - 120;
                                        window.scrollTo({
                                            top: Math.max(0, containerTopDoc),
                                            behavior: 'smooth'
                                        });
                                    }
                                }

                                targetEl.classList.add('address-highlight-pulse');
                                setTimeout(function() {
                                    targetEl.classList.remove('address-highlight-pulse');
                                }, 1400);
                            };

                            if (wasHidden) {
                                setTimeout(doScroll, 60);
                            } else {
                                doScroll();
                            }
                        }

                        document.addEventListener('DOMContentLoaded', function() {
                            var checkedRadio = document.querySelector('.extra-shipping-address input[type="radio"]:checked');
                            if (checkedRadio) {
                                showMoreShippingAddresses(false);
                                setTimeout(function() {
                                    var targetItem = checkedRadio.closest('.address-group');
                                    if (targetItem) {
                                        scrollAddressIntoView(targetItem, false);
                                    }
                                }, 100);
                            }
                        });

                        function refreshCheckoutAddresses(savedId, type, action) {
                            var currentSelectedShippingId = $('input[name="address_radio"]:checked').val();
                            var targetShippingId = (type === 'shipping' && savedId) ? savedId : currentSelectedShippingId;
                            var isGuestMode = (typeof window.isGuestClient !== 'undefined' && window.isGuestClient) 
                                || (window.location.search.indexOf('mode=guest') !== -1)
                                || (savedId === 'guest')
                                || (savedId === 'guest_bill')
                                || (targetShippingId === 'guest');

                            if (window.Swal) {
                                var successMsg = action === 'edit' 
                                    ? "{{ \Helper::language('user_address_update_successfully') }}" 
                                    : "{{ \Helper::language('address_added_successfully') }}";
                                Swal.fire({
                                    icon: 'success',
                                    title: "{{ \Helper::language('success') }}",
                                    text: successMsg,
                                    confirmButtonColor: "#fbb516",
                                    confirmButtonText: "OK",
                                    timer: 2500,
                                    timerProgressBar: true,
                                    customClass: {
                                        confirmButton: 'swal-custom-confirm'
                                    }
                                });
                            }

                            $.ajax({
                                url: "{{ route('checkout.get-addresses') }}",
                                type: "GET",
                                data: {
                                    selected_shipping_id: targetShippingId,
                                    mode: isGuestMode ? 'guest' : ''
                                },
                                dataType: "json",
                                success: function(data) {
                                    if (!data || !data.success) return;

                                    if (data.shipping_html) {
                                        $('#shippingAddressScrollContainer').html(data.shipping_html);
                                    }

                                    if (data.billing_html) {
                                        $('#billingAddressContainer').html(data.billing_html);
                                    }

                                    // Shipping More button
                                    var scrollContainer = document.getElementById('shippingAddressScrollContainer');
                                    var isScrollable = scrollContainer && scrollContainer.classList.contains('shipping-address-scrollable');
                                    if (data.shipping_count > 3) {
                                        if (isScrollable) {
                                            $('.extra-shipping-address').removeClass('d-none');
                                            $('#shippingMoreAddressesWrapper').hide();
                                        } else {
                                            $('#shippingMoreAddressesWrapper').show();
                                        }
                                    } else {
                                        $('#shippingMoreAddressesWrapper').hide();
                                    }

                                    // Billing "Add New" button visibility
                                    if (typeof window.toggleBillingAddress === 'function') {
                                        window.toggleBillingAddress();
                                    } else {
                                        if (data.has_billing) {
                                            $('.add_new_bill_address_div').addClass('invisible');
                                        } else {
                                            $('.add_new_bill_address_div').removeClass('invisible').removeClass('d-none');
                                        }
                                    }

                                    // Guest Shipping "Add New" button visibility (hide once 1 address is added)
                                    var isGuestClientFlag = (data.is_guest !== undefined) ? data.is_guest : (typeof window.isGuestClient !== 'undefined' && window.isGuestClient);
                                    if (isGuestClientFlag) {
                                        if (data.shipping_count > 0) {
                                            $('.add_new_address_div').addClass('d-none');
                                        } else {
                                            $('.add_new_address_div').removeClass('d-none');
                                        }
                                    }

                                    // Select the target shipping address
                                    var activeId = targetShippingId || data.default_shipping_id;
                                    if (activeId) {
                                        var $radio = $('#radioAddress' + activeId);
                                        if ($radio.length) {
                                            $("input[name='address_radio']").prop('checked', false);
                                            $radio.prop('checked', true);
                                            checkDeliveryAddressByArea(activeId);
                                            if (typeof scrollAddressIntoView === 'function') {
                                                scrollAddressIntoView($radio.closest('.address-group'), false);
                                            }
                                        }
                                    }

                                    // If billing was edited, highlight it
                                    if (type === 'billing' && savedId) {
                                        var $billItem = $('#billAddressGroupItem_' + savedId);
                                        if ($billItem.length && typeof scrollAddressIntoView === 'function') {
                                            scrollAddressIntoView($billItem, false);
                                        }
                                    }
                                },
                                error: function(xhr) {
                                    console.warn("Failed to refresh checkout addresses asynchronously:", xhr);
                                }
                            });
                        }
                    </script>

                    <p class="mt-2 mb-1"><span class="error red-text" id="user_address_error"></span></p>

                    <form class="checkout-form" id="addressNewForm">
                        <div class="add-new-address addressRadioCurrentShow d-none">
                            <div class="checkout-heading-flex-group">
                                <h5 class="mb-0">{{@Helper::language('add_address')}}</h5>
                            </div>
                            <div class="form-group">
                                <label for="">{{@Helper::language('name_label_web')}} <span class="text-red star">*</span></label>
                                <input type="text" value="{{old('name')}}" placeholder="{{@Helper::language('enter_name_web')}}" name="name" id="name" class="" placeholder="">
                            </div>
                            <div class="form-group has-validation">
                                <label for="">{{@Helper::language('phone_number')}} <span class="text-red star">*</span></label>
                                <div class="input-group phone-number">
                                    <select class="numbers" name="phonecode">
                                        <?php 
                                            $countryData = @$countryData->sortBy(['name', 'ASC']);
                                            $countryData = $countryData->values();
                                        ?>
                                        @foreach($countryData as $value)
                                        <option value="{{$value->phonecode}}">+{{$value->phonecode}}</option>
                                        @endforeach
                                    </select>
                                    <input type="tel" value="{{old('phone')}}" placeholder="{{@Helper::language('enter_phone_number_place')}} " maxlength="15" name="phone" id="phone">

                                </div>
                            </div>
                            <div class="form-group">
                                <label for="">{{@Helper::language('country_label_web')}} <span class="text-red star">*</span></label>
                                <select value="{{old('country_id')}}" onchange="getSubCatList(this)" name="country_id" id="country_id" class="form-select">
                                    <option value="">{{@Helper::language('choose_country_web')}}</option>
                                    @foreach($countryData as $value)
                                    <?php $selected = ''; ?>
                                    @if ($value->id == old('country_id'))
                                    <?php $selected = 'selected'; ?>
                                    @endif
                                    <option {{ $selected }} value="{{$value->id}}">{{$value->name}}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="form-group">
                                <label for="">{{@Helper::language('region_label_web')}}<span class="text-red star">*</span></label>
                                <select value="{{old('region_id')}}" onchange="getAreaList(this)" name="region_id" id="region_id" class="form-select">
                                    <option value="">{{@Helper::language('choose_region_web')}}</option>
                                </select>

                            </div>
                            <div class="form-group">
                                <label for="">{{@Helper::language('area_label_web')}}<span class="text-red star">*</span></label>
                                <select value="{{old('area_id')}}" name="area_id" id="area_id" class="form-select">
                                    <option value="">{{@Helper::language('choose_area_web')}}</option>
                                </select>
                            </div>
                            <div class="form-group">
                                <label for="">{{@Helper::language('city_label')}}<span class="text-red star">*</span></label>
                                <input type="text" value="{{old('city')}}" placeholder="Enter city" name="city" id="city" class="form-control">
                            </div>
                            <div class="form-group">
                                <label for="">{{@Helper::language('street_address')}}<span class="text-red star">*</span></label>
                                <textarea cols="5" rows="2" name="address" placeholder="Enter address"></textarea>
                                <div class="invalid-feedback">
                                    {{@Helper::language('checkout_street_address')}}
                                </div>
                            </div>
                
                            <div class="form-group">
                                <label for="">{{@Helper::language('zip_code_label')}}<span class="text-red star">*</span></label>
                                <input type="text" value="{{old('zip_code')}}" placeholder="Enter zip code" name="zip_code" id="zip_code" class="form-control">
                            </div>

                               {{-- Add delivery instruction --}}
                            <div class="form-group" style="border: 1px solid #DDDDDD; margin-bottom: 15px;padding: 15px 20px 0px 20px;">
                                <label for="instruction">Delivery Instructions (Optional)</label>
                                
                                <div class="mt-2 mb-2">
                                    <label for="instruction">Drop off Options&nbsp;&nbsp;</label>
                                    <br>
                                    <div class="radio-group">
                                        <input id="user_drop" class="radioPurchase" type="radio" name="delivery_options" value="1"/>
                                        <label for="user_drop">Hand over to Me</label>
                                    </div>
                                    &nbsp;&nbsp;
                                    <div class="radio-group">
                                        <input id="door_drop" value="2" class="radioPurchase" type="radio" name="delivery_options"/>
                                        <label for="door_drop">Leave it at my Door</label>
                                    </div>
                                </div>
                                <p class="sidebar-item">Please advise us of any special requirements,if applicable</p>
                                <div class="form-group">
                                    <textarea name="instruction" id="instruction" col="2" rows="1" placeholder="E.g. Leave at front door"></textarea>
                                </div>
                            </div>

                            <input type="hidden" name="checkout_address" id="checkout_address" value="0">
                            <input type="hidden" name="checkout_page" id="checkout_page" value="{{@$checkout_page_count}}">
                            <button type="submit" class="solid-button w-100">{{@Helper::language('submit_btn')}}</button>

                        </div>
                    </form>
                    <!-- End After Login Form -->


                    <!-- Start Edit Form  -->
                    <form class="checkout-form addressEditform d-none" id="addressEditForm">
                    </form>
                    <!-- End Edit Form -->

                    {{-- Existing Bill Address  --}}
                    
                    @php
                    $user = auth()->guard('user')->user();
                    @endphp

                    @if($user && $user->is_guest_user != 1)
                    <div class="d-flex align-items-center justify-content-between mb-2 mt-5 gap-2" style="min-height: 32px; flex-wrap: nowrap;">
                        <h5 class="mb-0 text-nowrap">Billing Address</h5>
                        <a href="javascript:void(0)" class="add_new_bill_address_div open-address-modal btn btn-sm btn-outline-dark d-inline-flex align-items-center gap-2 py-1 px-3 {{ $UserBillAddressData->isNotEmpty() ? 'invisible' : '' }}" data-type="billing" data-action="add" data-is-checkout="1" style="font-size: 12.5px; font-weight: 600; border-radius: 20px; white-space: nowrap; transition: opacity 0.15s ease, visibility 0.15s ease;">
                            <i class="fa fa-plus-circle text-warning" style="font-size: 14px;"></i>
                            <span>Add New</span>
                        </a>
                    </div>
                    {{-- 🟢 Logged-in real user --}}
                    <div style="margin-top:15px;margin-bottom:20px;">
                        <div class="check-group">
                            <input 
                                class="form-check-input" 
                                type="checkbox" 
                                name="same_address"
                                value="1"
                                id="sameAddress" style="transform: scale(1.3); margin-right: 10px; border: 1px solid #858584; cursor: pointer;"
                            >
                            <label class="form-check-label" for="sameAddress" style="cursor: pointer;">
                                <span style="color: #858584; font-size:20px;">
                                    Same as shipping address.
                                </span>
                            </label>
                        </div>
                    </div>

                    <div id="billingAddressContainer">
                        @include('frontend.checkout.partials.billing-address-list', ['UserBillAddressData' => $UserBillAddressData, 'user' => $user])
                    </div>
                    <p class="mt-2 mb-1"><span class="error red-text" id="billing_address_error"></span></p>
                    <form class="checkout-form billAddressEditform d-none" id="billAddressEditForm">
                    </form>

                    @else
                    {{-- 🟡 Guest user OR no user --}}
                    {{-- Hide checkbox and send value automatically --}}
                    <input type="hidden" name="same_address" id="sameAddress" value="1">
                    @endif

                </div>
                <div class="col-xl-4 col-md-6 checkout-col store-contact-information" style="display: none;">
                    <h5 class="checkout-head">1. {{@Helper::language('store_label_web')}}</h5>
                    <div class="checkout-heading-flex-group">
                        <h5 class="mb-0">{{@Helper::language('contact_details_web')}}</h5>
                        @if($isGuestUser)
                            <p class="small text-muted mb-0" style="font-size: 12px;"><i class="fa fa-info-circle text-warning me-1"></i>Contact details from above section will be used for this order.</p>
                        @else
                            <p class="after-login">{{($userData->first_name).' '.($userData->last_name)}} | <a href="mailto:{{$userData->email}}" class="border-button">{{$userData->email}}</a></p>
                        @endif
                    </div>
                    <div class="checkout-heading-flex-group">
                        <h5 class="mb-0">{{@Helper::language('select_store_web')}}</h5>
                       
                    </div>  
                    <!-- After Login Form -->
                    
                    <form class="checkout-form" >
                        <div class="address-group store_na" style="display: none;" >
                            <p>N/A</p>
                        </div>
                        <div class="location-permission" style="display: none;" >
                            @if($storeMapData->count() > 0)
                            <?php  ?>
                            @foreach($storeMapData as $key => $map) 
                        
                            <div class="address-group radio-group">
                                <div class="radio-btn">
                                    <input id="radioStoreLocation{{$key}}" type="radio" name="store_location_radio" class="addressRadioCurrent" value="{{@$map->id}}" />
                                    <label onclick="getStoreAddress('{{$map->id}}')" for="radioStoreLocation{{$key}}"></label>
                                    <div class="detail">


                                        <p class="title-two black-text mb-0">{{@$map->store_name}}</p>
                                        <address class="title-two black-text mb-0">{{$map->address}}</address>
                                        @php
                                            $date = date('m/d/Y h:i:s a', time());
                                            $weekname = date('l', strtotime($date));                                       
                                            $weekhours = @Helper::weeklist($weekname);
                                            
                                            $storetime =@Helper::storeTime($map->id,$weekhours->id);
                                            
                                            $start_time =date("H:i", strtotime($storetime->start_time));
                                            $end_time = date("H:i", strtotime($storetime->end_time));
                                        @endphp 
                                        @if($start_time!=="00:00" && $end_time!=="00:00")
                                        <span class="title-two grey-text mb-0">{{@Helper::language('business_hours')}} : {{$start_time}} to {{$end_time}} </span>
                                        @endif
                                        @php
                                            $contactNumber = '';
                                            if($map->phone_code){
                                                $contactNumber .= '+'.$map->phone_code.' ';
                                            }
                                            if($map->contact_number){
                                                $contactNumber .= $map->contact_number;
                                            }

                                        @endphp
                                        @if($contactNumber!="")
                                            <p class="d-flex align-item-center title-two grey-text mb-0">Contact number: <a href="tel:{{ @$contactNumber?:''}}">{{ @$contactNumber?:''}}</a></p> 
                                        @endif
                                        <span class="title-two text-green mb-0">{{@Helper::language('In_store_pickup_only_label')}}</span>
                                    </div>
                                </div>
                                <span class="store-pin text-sm black-text mb-0"><i class="icon-location"></i>{{number_format(@$map->distance,2)}} mi</span>
                            </div>
                            @endforeach
                            @endif
                            <input type="hidden" name="store_id" id="store_id" value="">
                        </div>
                        <span class="error red-text" id="store_location_radio_error"></span>  
                                       
                    </form>
                    <!-- End After Login Form -->

                </div>
                <div class="col-xl-4 col-md-6 checkout-col">
                    <h5 class="checkout-head">2. {{@Helper::language('payment_method_label')}}</h5>
                    <form class="checkout-form">
                        <div class="card-payment-group">
                             <div class="payment-group-block border-bottom-0 mb-0 momo-pay">
                                <div class="radio-group">
                                    <input id="momo" type="radio" name="payment-method" value="1" class="radioCard">
                                    <label for="momo">Credit Card/Debit Card/MOMO</label>
                            <i class="icon-momo"></i>
                        </div>
                </div>
                <div class="payment-group-block mb-0">
                    <div class="radio-group mb-0">
                        <input id="CashOnDelivery" type="radio" value="3" name="payment-method" class="radioCard">
                        <label for="CashOnDelivery"> {{@Helper::language('cash_on_delivery_label')}}</label>
                        <i class="icon-wallet"></i>
                    </div>
                </div>
                <span class="error red-text" id="payment_method_error"></span>
            </div>

            </form>
        </div>
        <div class="col-xl-4 col-md-6 checkout-col">
            <h5 class="checkout-head">3. {{@Helper::language('order_summary')}}</h5>
            <div class="order-summary-body">
                <h6 id="basket_total" class="toggle1 toggled-on"> </h6>

                <div class="cart-item-list toggled-on">
                    @php
                    $original_price =0;
                    $total_discount_price =0;
                    $product_discount_price = 0;
                    $is_product_discount = false;
                    $freeItems = [];
                    $discountFlag = false;
                    $discountTotal = 0;
                    $total_quantity = 0;
                    $offerCheck=false;
                    @endphp
                    @foreach ($productData as $result)
                        @php
                        $product_title = '';
                        $product_title = $result->get_product_details->product_name; $image_not_found = 'Image not available';
                        $product_image = $result->get_product_details->get_product_images->first();
                        if($is_buy_now == 0)
                        {
                            $bogo_cart = $result->cart->where('user_id', $user_id)->sortByDesc('id')->first();
                            $is_bogo = $bogo_cart ? $bogo_cart->is_bogo : 0;
                            $is_offer = $bogo_cart ? $bogo_cart->is_offer : 0;
                            $discount_amount = $bogo_cart ? $bogo_cart->discount_amount : null;
                            $offer_type = $bogo_cart ? $bogo_cart->offer_type : null;
                        }
                        else
                        {
                            $is_bogo = $result->is_bogo ?? 0;
                            $is_offer = $result->is_offer ?? 0;
                            $discount_amount = $result->discount_amount ?? null;
                            $offer_type = $result->offer_type ?? null;
                        }

                        $product_unit = Helper::getUnitById($result->variant_uof);
                 
                        if (empty($variant_quantity)) {
                            $qty = Helper::getUserCartQuantity($result->id, $user_id);
                        } else {
                            $qty = $variant_quantity;
                        }

                        $org_price = @$result->variant_price ? ($result->variant_price * $qty) : 0;
                        $discount_price = $org_price;

                        // ✅ Apply offer or variant discount
                        if (!$is_bogo && $is_offer) {
                            $offerCheck=true;
                            if ($offer_type == 'flat') {
                                $discount_price = max(0, $org_price - ($discount_amount * $qty));
                            } elseif ($offer_type == 'percentage') {
                                $discount_price = max(0, $org_price - ($org_price * $discount_amount / 100));
                            }
                            $is_product_discount = true;
                        } elseif ($result->variant_discounted_price && $result->variant_discounted_price != 0) {
                            $discount_price = $result->variant_discounted_price * $qty;
                            $is_product_discount = true;
                        }

                        // ✅ Accumulate totals
                        $original_price += $org_price;
                        $product_discount_price += $discount_price;
                        $total_discount_price += ($org_price - $discount_price);


                        // Bogo check
                        if ($is_bogo) {
                                $freeItems[] = $result;
                            }
                    @endphp
                    <div class="single-product cart-product-item" id="cart-item-row-{{ $result->id }}" data-variant-id="{{ $result->id }}">
                        <div class="product-img">
                            <a href="{{ route('productdetails', ['id' => Helper::encodeUrl($result->get_product_details->id)]) }}">
                                @if (file_exists(public_path() . '/uploads/product/' . $product_image->image))
                                <img src="{{ asset('uploads/product/' . $product_image->image) }}" title="{{ $product_title }}" alt="{{ $product_title }}" />
                                @else
                                <img src="{{ asset('assets/frontend/images/image-not-avilable.png') }}" title="{{ $image_not_found }}" alt="{{ $image_not_found }}">
                                @endif
                            </a>
                        </div>
                        <div class="product-detail">
                            <div class="product-detail-main">
                                <h6><a href="{{ route('productdetails', ['id' => Helper::encodeUrl($result->get_product_details->id)]) }}" class="heading-six mb-0">{{ $product_title }}</a></h6>
                                <p class="quantity"> {{@Helper::language('volume')}}<span>: {{ @$result->variant_size ? $result->variant_size . ' ' . $product_unit : '' }}</span></p>
                                @php
                                if(empty($variant_quantity)){
                                    $qty = (int) Helper::getUserCartQuantity($result->id,$user_id);
                                }else{
                                    $qty = (int) $variant_quantity;
                                }

                                if ($qty <= 0) {
                                    $qty = 1;
                                }

                                // Update total quantity logic
                                $effective_qty = $is_bogo ? ($qty * 2) : $qty;
                                $total_quantity += (int) $effective_qty;

                                @endphp
                                 <span class="counters mb-0">
                                    <input class="counters__input" type="text"
                                        value="{{$qty}}"
                                        name="counters" size="5" id="qty_ince_{{$result->id}}"
                                        data-available-qty="{{ $result->available_qty ?? 0 }}"
                                        readonly="readonly" />
                                    <a class="counters__increment" onclick="quntityIncreaseOrDecrease('{{Helper::encodeUrl($result->get_product_details->id)}}','{{$result->id}}','incr',{{$is_offer ?? 0}}, this);"  href="javascript:void(0)" data-id="{{$result->id}}" data-available-qty="{{ $result->available_qty ?? 0 }}">
                                        <svg width="24" height="24" viewBox="0 0 24 24"
                                            fill="none" xmlns="http://www.w3.org/2000/svg">
                                            <g id="plus">
                                                <path id="Vector"
                                                    d="M19.1999 11.2H12.8V4.79995C12.8 4.35845 12.4416 4 11.9999 4C11.5584 4 11.2 4.35845 11.2 4.79995V11.2H4.79995C4.35845 11.2 4 11.5584 4 11.9999C4 12.4416 4.35845 12.8 4.79995 12.8H11.2V19.1999C11.2 19.6416 11.5584 20 11.9999 20C12.4416 20 12.8 19.6416 12.8 19.1999V12.8H19.1999C19.6416 12.8 20 12.4416 20 11.9999C20 11.5584 19.6416 11.2 19.1999 11.2Z"
                                                    fill="#242424" />
                                            </g>
                                        </svg>
                                    </a>
                                    <a class="counters__decrement" style="cursor: pointer;"  onclick="quntityIncreaseOrDecrease('{{Helper::encodeUrl($result->get_product_details->id)}}','{{$result->id}}','desc',{{$is_offer ?? 0}}, this);">
                                        <svg width="24" height="24" viewBox="0 0 24 24"
                                            fill="none" xmlns="http://www.w3.org/2000/svg">
                                            <path
                                                d="M4.95996 12.9203H19.0399C19.5702 12.9203 20 12.4905 20 11.9601C20 11.4298 19.5703 11 19.0399 11H4.95996C4.4298 11.0001 4 11.4299 4 11.9602C4 12.4905 4.4298 12.9203 4.95996 12.9203Z"
                                                fill="#242424" />
                                        </svg>
                                    </a>
                                </span>
                            </div>
                            <ul>
                                <li class="product-pricing">
                                    @php
                                        $single_original_price = $result->variant_price;
                                        $final_price = $single_original_price;

                                        if (!$is_bogo && $is_offer) {
                                            if ($offer_type == 'flat') {
                                                $final_price = max(0, $single_original_price - $discount_amount);
                                            } elseif ($offer_type == 'percentage') {
                                                $final_price = max(0, $single_original_price - ($single_original_price * $discount_amount / 100));
                                            }
                                        } elseif ($result->variant_discounted_price && $result->variant_discounted_price != 0) {
                                            $final_price = $result->variant_discounted_price;
                                        }
                                    @endphp

                                    @if ($final_price < $single_original_price)
                                        <h5>
                                            {{ Helper::numberFormat($final_price) }}{{ Helper::Settings('currency_symbol') }}
                                            <span>{{ Helper::numberFormat($single_original_price) }}{{ Helper::Settings('currency_symbol') }}</span>
                                        </h5>
                                    @else
                                        <h5>{{ Helper::numberFormat($single_original_price) }}{{ Helper::Settings('currency_symbol') }}</h5>
                                    @endif
                                </li>

                                <li>
                                    <a href="javascript:void(0)" onclick="removeCartItem('{{ $result->id }}', this)" class="link-button">{{@Helper::language('remove_btn')}}</a>
                                </li>
                                <input type="hidden" name="offer_status[]" value="{{ $is_offer }}">
                                <input type="hidden" name="offer_type[]" value="{{ $offer_type ?? '' }}">
                                <input type="hidden" name="discount_amount[]" value="{{ $discount_amount ?? 0 }}">
                                <input type="hidden" name="bogo_status[]" value="{{ $is_bogo }}">
                                <input type="hidden" value="{{ $result->id }}" name="pvariant_Ids[]">
                                <input type="hidden" value="{{$qty?:0}}" name="buy_quantity[]">
                                <input type="hidden" value="{{@$result->variant_price}}" name="buy_org_price">
                                <input type="hidden" value="{{@$result->variant_discounted_price}}" name="buy_discounted_price">
                            </ul>
                        </div>
                    </div>
                    @endforeach
                    {{-- //loop close/ --}}
            
                     @php
                        if (isset($discountDetails['minimum_amount'], $discountDetails['discount_type'], $discountDetails['discount_value']) && empty($freeItems) && !$offerCheck)
                          {
                            $min = $discountDetails['minimum_amount'];
                            $upto = $discountDetails['upto_amount'];
                            $type = $discountDetails['discount_type'];
                            $value = $discountDetails['discount_value'];

                            if ($product_discount_price >= $min) {
                                $discountFlag = true;

                                if ($type == 'flat') {
                                    $discountTotal = $value;
                                } elseif ($type == 'percentage') {
                                    $rawDiscount = ($value / 100) * $product_discount_price;
                                    $discountTotal = $rawDiscount <= $upto ? $rawDiscount : $upto;
                                }
                            }
                        }

                        $finalPrice = $product_discount_price - $discountTotal;

                    @endphp

                </div>
                <input type="hidden" name="discount_flag" id="discount_flag" value="{{ isset($discountFlag) && $discountFlag ? 1 : 0 }}">
                <input type="hidden" name="discount_amount" id="discount_amount" value="{{ $discountTotal }}">
                <input type="hidden" name="freeItemCount" id="freeItemCount" value="{{ count($freeItems) }}">
                <input type="hidden" value="{{ $total_quantity}}" name="basket_quantity" id="basket_quantity">


                
                <!-- Free Items Section -->
                @if (count($freeItems) > 0)
                    <div class="cart-item-list toggled-on free-item-section" id="free-items-section">
                        <h5 id="free-items-heading">
                            You have unlocked <span id="free-items-count">{{ count($freeItems) }}</span> free <span id="free-items-unit">{{ count($freeItems) === 1 ? 'item' : 'items' }}</span>! 
                            <i class="fas fa-smile" style="font-size: 20px;"></i>
                        </h5>
                        @foreach ($freeItems as $freeItem)
                            @php
                                $product_title = $freeItem->get_product_details->product_name;
                                $product_image = $freeItem->get_product_details->get_product_images->first();
                                $price_to_show = $freeItem->variant_discounted_price && $freeItem->variant_discounted_price != 0
                                    ? $freeItem->variant_discounted_price
                                    : $freeItem->variant_price;
                            @endphp
                            <div class="single-product free-product-item" id="free-item-row-{{ $freeItem->id }}" data-variant-id="{{ $freeItem->id }}">
                                <div class="product-img">
                                     <a href="#">
                                    @if ($product_image && file_exists(public_path('uploads/product/' . $product_image->image)))
                                        <img src="{{ asset('uploads/product/' . $product_image->image) }}" alt="{{ $product_title }}" />
                                    @else
                                        <img src="{{ asset('assets/frontend/images/image-not-avilable.png') }}" alt="Image not available" />
                                    @endif
                                     </a>
                                </div>
                                <div class="product-detail">
                                    <div class="product-detail-main">
                                        <h6>{{ $product_title }}</h6>
                                        <p class="quantity"> {{@Helper::language('volume')}}<span>: {{ @$freeItem->variant_size ? $freeItem->variant_size . ' ' . $product_unit : '' }}</span></p>
                                        @php
                                        if(empty($variant_quantity)){
                                            $qty = Helper::getUserCartQuantity($freeItem->id,$user_id);
                                        }else{
                                            $qty =$variant_quantity;
                                        }
                                        @endphp
                                        <p class="quantity"> Free {{@Helper::language('quantity')}}: <span class="free-item-qty" id="free-qty-{{ $freeItem->id }}">{{$qty}}</span></p>
                                    </div>
                                    <ul>
                                        <li class="product-pricing">
                                            <h5>
                                                {{ '0' }} {{Helper::Settings('currency_symbol')}}
                                            </h5>
                                        </li>
                                    </ul>
                                </div>
                            </div>
                        @endforeach
                    </div>
                @endif

                <div class="form-group mb-30">
                    <div class="loyalty-points-form-group">
                        <label for=""><i class="icon-discount"></i>{{@Helper::language('coupons')}}</label>
                        <input type="text" id="coupon" value="" required="" placeholder="{{@Helper::language('apply_coupons_plac')}}">
                        <button class="link-button remove-btn" id="apply-coupon">{{@Helper::language('apply')}}</button>
                        <a onclick="location.reload();" style="display: none;" class="link-button remove-btn" id="clear-coupon">{{@Helper::language('clear')}}</a>
                        <span class="" id="coupon_error"></span>
                    </div>
                    <div id="coupon-success-box" style="display: none;" class="coupon-success-box">
                        <div class="icon-circle">
                            <i class="checkmark-icon">✔</i>
                        </div>
                        <div class="coupon-success-text">
                            <div id="applied-code" class="applied-code">COUPONCODE</div>
                            <div id="coupon-saved-msg">You just saved 50 GH₵ on your order</div>
                        </div>
                        <div class="close-icon" id="coupon-close">×</div>
                    </div>
                    <div class="invalid-feedback">
                        Please enter
                    </div>
                </div>

                {{-- Reward Points --}}
               @if(auth()->guard('user')->check() && !auth()->guard('user')->user()->is_guest_user)
                <div class="form-group mb-30">
                    <div class="collapsible-header" onclick="toggleRewardSection()">▶ Apply Reward Points </div>

                    <div class="reward-container" id="rewardSection">
                        <div class="reward-boxes">
                            <div class="box">
                            <h2>{{$totalPoints}}</h2>
                            <p><strong>Reward Points</strong><br>You have</p>
                            </div>
                            <div class="box">
                            @if($loyaltyInfo)
                                <h2>{{ Helper::Settings('currency_symbol') }} {{ $loyaltyInfo->redeem_ghs_value / $loyaltyInfo->points_per_ghs }}</h2>
                            @else
                                <h2> - </h2>
                            @endif
                            <p><strong>Per Reward Point</strong><br>Amount</p>
                            </div>
                        </div>

                        <div class="input-group calculation-container" style="margin-bottom: 10px; display: flex; flex-direction: column;">
                            <label for="points" style="font-weight: bold;">Enter Your Reward Points:</label>
                            <div class="input-row">
                                <input type="number" id="points" value="0" oninput="calculateAmount()">
                                <span class="amount-display" id="amountDisplay">equals to {{Helper::Settings('currency_symbol')}} 0.00</span>
                                <span class="clear-display"> <button onclick="location.reload();" style="display: none;" class="remove-btn" id="clear-reward">{{@Helper::language('clear')}}</button></span>
                            </div>
                           
                            <div class="mt-3" id="reward_error"></div>
                        </div>

                        <button class="reward-button" id="reward-button" onclick="applyReward()">APPLY</button>

                        <div id="reward-success-box" class="reward-success-box"  style="display: none;">
                        <div class="reward-icon-circle">
                            <i class="reward-checkmark-icon">✔</i>
                        </div>
                        <div class="reward-success-text" id="reward-success-text">500 Reward Points Redeemed</div>
                        <div class="close-icon" id="reward-close">×</div>
                        </div>
                    </div>
                </div>
                @endif

                <div class="form-group mb-30">
                    <h6>Gift Message</h6>
                    <!--GiftCard Image -->
                    <div style="margin-bottom: 5px">
                         <img src="{{ asset('assets/frontend/images/Gift-Card_Icon.png') }}" title="Gift-Card" alt="Gift-Card"  width="100" height="80">
                    </div>
                    <div class="check-group terms-conditions" style="display: flex; align-items: center;margin:0px !important;">
                        <input class="form-check-input" type="checkbox" value="" id="userGift">
                        <label class="form-check-label">
                    <span style="color: #858584 !important;cursor: default;">Select this option to include personalized message written on a card, enhancing the uniqueness of your gift.
                        <br><b style="color:black" > The cost will be 20.00 {{Helper::Settings('currency_symbol')}}.</b></span></label>
                    </div>
                    <div class="d-none mt-2" id="giftDiv">
                        <label for="">Recipient's Name</label>
                        <input type="text" id="giftRecipient" value="" required="" placeholder="Recipient's Name">
                        <span class="" id="gift_error"></span>
                        <br><br>
                        <label for="">Gift Message</label> 
                        <textarea cols="5" rows="2" name="giftMessage" id="giftMessage" required="" 
                        placeholder="Enter a special message for the recipient here"></textarea>
                        <span class="" id="gift_error2"></span>
                    </div>  
                </div>
                <div class="price-detail">
                    <h6> {{@Helper::language('price_detail_label')}}( {{$total_quantity}} {{@Helper::language('items')}})</h6>
                    <ul class="price-list">

                        <div class="cart-total-summary mb-2">
                            @if($finalPrice < $product_discount_price)
                                {{-- Original price with strike-through --}}
                                <li>
                                    <strong>Total MRP:</strong>
                                    <span class="original">
                                        {{ number_format($product_discount_price, 2) }} {{ Helper::Settings('currency_symbol') }}
                                    </span>
                                </li>

                                <li>
                                    <strong>Cart Discount:</strong>
                                    <span class="cart-discount">
                                        - {{ number_format($discountTotal, 2) }} {{ Helper::Settings('currency_symbol') }}
                                    </span>
                                </li>


                                {{-- Final discounted price --}}
                                <li>
                                    <strong></strong>
                                    <span class="discounted cart-final-price">
                                        {{ number_format($finalPrice, 2) }} {{ Helper::Settings('currency_symbol') }}
                                    </span>
                                </li>
                            @else

                                <li> <strong>Total MRP:</strong> <span id="total-mrp-amount">{{@Helper::numberFormat($original_price)}} {{Helper::Settings('currency_symbol')}}</span></li>
                                <li id="li-discount-on-mrp" style="{{ $total_discount_price > 0 ? '' : 'display: none;' }}">
                                    <span>Discount on MRP:</span>
                                    <span class="discounted" id="discount-on-mrp-amount">
                                        - {{ number_format($total_discount_price, 2) }} {{ Helper::Settings('currency_symbol') }}
                                    </span>
                                </li>
                                
                            @endif
                        </div>

                        @if(Helper::Settings('tax')!=0)
                        <li><span>Tax ( {{Helper::Settings('tax')}} %)</span>
                            @php                          
                            $tax_amount = @Helper::numberFormat(((int) Helper::Settings('tax') / 100) * $product_discount_price);
                            @endphp
                            <span id="tax-amount">{{$tax_amount}} {{Helper::Settings('currency_symbol')}}</span>
                        </li>
                        @php
                        $product_discount_price = @Helper::numberFormat($product_discount_price + $tax_amount);
                        @endphp
                        @endif

                        
                        <li id="li-coupon" style="display: none;"><span>Coupon Discount</span> <span id="coupon_code_amount_text"></span></li>
                        <input type="hidden" value="" id="coupon_code_id">
                        <input type="hidden" value="" id="coupon_percentage">
                        <input type="hidden" value="" id="coupon_code_amount">
                        <input type="hidden" value="" id="coupon_min_amount">

                        <li id="li-reward" style="display: none;"><span>Reward Discount</span> <span id="reward_amount_text"></span></li>
                        <input type="hidden" value="" id="reward_id">
                        <input type="hidden" value="" id="conversion_rate">
                        <input type="hidden" value="" id="reward_points">

                        <input type="hidden" id="base_total" value="{{ $finalPrice > 0 ? $finalPrice : $product_discount_price }}">
                        <input type="hidden" id="coupon_applied" value="">
                        <input type="hidden" id="coupon_code" value="">
                        <input type="hidden" id="reward_applied" value="">
                        <input type="hidden" id="reward_discount_applied" value="">

                        <li style="display: none;" id="delivery_li"><span id="delivery_charge" class="delivery-display">Delivery Charges</span>
                            <span id="delivery_fee" class="delivery-display"></span>
                            <input type="hidden" id="inp-delivery-fee" value="">
                        </li>

                        <li style="display:none ;" id="gift_charge_li">
                            <span>Personalized Gift Card</span> 
                            <span id="gift_charge_text">20.00 {{Helper::Settings('currency_symbol')}}</span>
                        </li>
                     
                        <input type="hidden" id="page_reload_flag" name="page_reload_flag" value="0">

                    </ul>
                    <div class="total-amount">
                        <h5>{{ @Helper::language('total_amount_label') }}</h5>
                        <h5 id="grand-total-amount">
                            {{ @Helper::numberFormat($finalPrice > 0 ? $finalPrice : $product_discount_price) }} {{ Helper::Settings('currency_symbol') }}
                        </h5>
                        <input type="hidden" id="inp-grand-total-amount" value="{{ $finalPrice > 0 ? $finalPrice : $product_discount_price }}">
                    </div>
                </div>
                <div class="check-group terms-conditions">
                    <input class="form-check-input" id="terms_conditions" name="terms_conditions" type="checkbox" value="">
                    <label class="form-check-label">{{@Helper::language('i_agree_to_the')}} <a target="_blank" href="{{route('termsCondition')}}" class="border-button">{{@Helper::language('terms_&_conditions')}}</a>{{@Helper::language('and_label')}} <a href="{{route('privacyPolicy')}}" target="_blank" class="border-button"> {{@Helper::language('privacy_policy')}}</a>
                        <p><span class="error red-text" id="terms_conditions_error"></span></p>
                    </label>
                </div>
                <input type="hidden" value="{{$is_buy_now?:0}}" id="buy-now">

                <a href="javascript:void(0)" class="solid-button w-100 fw-bold" style="font-size:1.1rem;" onclick="return placeOrder()">{{@Helper::language('place_order_btn')}}</a>
            </div>
        </div>
    </div>
    </div>
    </div>
</section>
<!--  -->
<div class="modal order-successfully-modal fade p-0" id="OrderSuccessfully" tabindex="-1" aria-modal="true" role="dialog">



</div>
<!--  -->

<script src="{{ asset('assets/frontend/js/jquery.min.js') }}"></script>
<script src="https://ajax.aspnetcdn.com/ajax/jquery.validate/1.11.1/jquery.validate.min.js"></script>

<script>
    $('.shippingAddress input[type="checkbox"]').change(function() {
        if ($(this).is(":checked")) {
            $('.shipping-info').addClass('show');
        } else {
            $('.shipping-info').removeClass('show');
        }
    });

    $('.shippingAddress input[type="checkbox"]').change(function() {
        if ($(this).is(":checked")) {
            $('.shipping-info').addClass('show');
        } else {
            $('.shipping-info').removeClass('show');
        }
    });

    $(document).ready(function() {
        $("input[name$='address-radio']").click(function() {
            $('.addressNewform').addClass('d-none');
            $(document).find("#addressEditForm").html('');

        });
    });

    // Edit address handlers are unified and delegated via .open-address-modal in address-modal.blade.php



    var validation_name_required = "{{ \Helper::language('name_field_is_required'); }}";
    var validation_name_max_required = "{{ \Helper::language('the_name_may_not_be_greater_than_40_characters'); }}";
    var validation_email_required = "{{ \Helper::language('email_field_required') ?: 'Email field is required'; }}";
    var validation_email = "{{ \Helper::language('enter_valid_email_validation') ?: 'Please enter a valid email'; }}";
    var validation_phone_required = "{{ \Helper::language('phone_number_field_is_required'); }}";
    var validation_phone_minlength = "{{ \Helper::language('phone_number_min_max'); }}";
    var validation_phone_maxlength = "{{ \Helper::language('phone_number_min_max'); }}";
    var validation_country_required = "{{ \Helper::language('validation_country_required'); }}";
    var validation_region_required = "{{ \Helper::language('validation_region_required'); }}";
    var validation_area_required = "{{ \Helper::language('validation_area_required'); }}";
    var validation_zip_code_required = "{{ \Helper::language('zipcode_field_is_required'); }}";
    var validation_city_required = "{{ \Helper::language('city_field_is_required'); }}";
    var validation_address_required = "{{ \Helper::language('address_field_is_required'); }}";
    var test = $("#addressEditForm").validate({
        // in 'rules' user have to specify all the constraints for respective fields
        rules: {
            name: {
                required :true,
                maxlength:40,
            },
            phone: {
                required: true,
                minlength: 8,
                maxlength: 15
            },
            country_id: "required",
            region_id: {
                required: true,
            },
            area_id: "required",
            address: "required",
            zip_code: "required",
            city: "required",
        },
        // in 'messages' user have to specify message as per rules
        messages: {
            name: {
                required:validation_name_required,
                maxlength:validation_name_max_required
            },
            phone: {
                required: validation_phone_required,
                minlength: validation_phone_minlength,
                minlength: validation_phone_maxlength,

            },
            country_id: validation_country_required,
            region_id: validation_region_required,
            area_id: validation_area_required,
            address: validation_address_required,
            zip_code: validation_zip_code_required,
            city: validation_city_required,

        },
        submitHandler: function() {
            var form_data = new FormData($('#addressEditForm')[0]);

            // var checkout_page = 1;
            action_url = "{{ route('upadte-address') }}";
            var csrf = "{{ csrf_token() }}";
            $.ajax({
                url: action_url,
                data: form_data,
                headers: {
                    'X-CSRF-TOKEN': csrf
                },
                processData: false,
                contentType: false,
                type: "POST",
                dataType: 'json',
                beforeSend: function() {
                    $(".loader").fadeIn();
                    $('.loader').css("visibility", "visible");
                },
                success: function(response) {
                    $('.loader').css("visibility", "hidden");
                    var url = "{{route('checkout')}}";
                    window.location.href = url;
                },
            });
        }
    });

    // Handled by unified openAddressModal
    /* $('.EditAddress') moved to modal */

    // Bill Adddress
    var test2=$("#billAddressEditForm").validate({
        rules: {
            bill_name: {
                required :true,
                maxlength:40,
            },
            bill_phone: {
                required: true,
                minlength: 8,
                maxlength: 15
            },
            bill_country_id: "required",
            bill_region_id: {
                required: true,
            },
            bill_area_id: "required",
            bill_address: "required",
            bill_zip_code: "required",
            bill_city: "required",
        },
        messages: {
            bill_name: {
                required:validation_name_required,
                maxlength:validation_name_max_required
            },
            bill_phone: {
                required: validation_phone_required,
                minlength: validation_phone_minlength,
                minlength: validation_phone_maxlength,

            },
            bill_country_id: validation_country_required,
            bill_region_id: validation_region_required,
            bill_area_id: validation_area_required,
            bill_address: validation_address_required,
            bill_zip_code: validation_zip_code_required,
            bill_city: validation_city_required,

        },
        submitHandler: function() {
            var form_data = new FormData($('#billAddressEditForm')[0]);

            action_url = "{{ route('update-bill-address') }}";
            var csrf = "{{ csrf_token() }}";
            $.ajax({
                url: action_url,
                data: form_data,
                headers: {
                    'X-CSRF-TOKEN': csrf
                },
                processData: false,
                contentType: false,
                type: "POST",
                dataType: 'json',
                beforeSend: function() {
                    $(".loader").fadeIn();
                    $('.loader').css("visibility", "visible");
                },
                success: function(response) {
                    $('.loader').css("visibility", "hidden");
                    var url = "{{route('checkout')}}";
                    window.location.href = url;
                },
            });
        }
    });



    // Handled by unified openAddressModal
    /* $('.EditBillAddress') moved to modal */

    function getSubCatList(thisitem) {

        var idCountry = $('#country_id').val();
        var cat_id = $('#cat_id').val();
        $('#region_id').html('');
        $('#region_id').html('<option value="">{{@Helper::language("choose_region_web")}}</option>');
        $('#area_id').html('<option value="">{{@Helper::language("choose_area_web")}}</option>');
        $.ajax({
            url: "{{ route('getsubcatlist') }}",
            type: "POST",
            data: {
                id: idCountry,
                cat_id: cat_id,
                _token: '{{ csrf_token() }}'
            },
            dataType: 'json',
            success: function(result) {
                console.log(result);
                $('#region_id').html('<option value="">{{@Helper::language("choose_region_web")}}</option>');
                $.each(result.sub, function(key, value) {
                    var selected = '';
                    selected = value.country_id == idCountry ? "selected" : "";
                    $("#region_id").append('<option ' + selected + ' value="' + value.id +
                        '">' +
                        value.title + '</option>');
                });
            }
        });
    }

    function getAreaList(thisitem) {

        var idCountry = $('#region_id').val();
        var cat_id = $('#cat_id').val();

        $('#area_id').html('');
        $('#area_id').html('<option value="">{{@Helper::language("choose_area_web")}}</option>');
        $.ajax({
            url: "{{ route('getarealist') }}",
            type: "POST",
            data: {
                id: idCountry,
                cat_id: cat_id,
                _token: '{{ csrf_token() }}'
            },
            dataType: 'json',
            success: function(result) {
                console.log(result);
                $('#area_id').html('<option value="">{{@Helper::language("choose_area_web")}}</option>');
                $.each(result.sub, function(key, value) {
                    var selected = '';
                    selected = value.area_id == idCountry ? "selected" : "";
                    $("#area_id").append('<option ' + selected + ' value="' + value.id +
                        '">' +
                        value.title + '</option>');
                });
            }
        });
    }

        function getBillSubCatList(thisitem) {
        var idCountry = $('#bill_country_id').val();
        var cat_id = $('#cat_id').val();   
        

        $('#bill_region_id').html('');
        $('#bill_region_id').html('<option value="">{{@Helper::language("choose_region_web")}}</option>');
         $('#bill_area_id').html('<option value="">{{@Helper::language("choose_area_web")}}</option>');
        $.ajax({
            url: "{{ route('getsubcatlist') }}",
            type: "POST",
            data: {
                id: idCountry,
                cat_id: cat_id,
                _token: '{{ csrf_token() }}'
            },
            dataType: 'json',
            success: function(result) {
                $('#bill_region_id').html('<option value="">{{@Helper::language("choose_region_web")}}</option>');
                $.each(result.sub, function(key, value) {
                    var selected = '';
                    selected = value.country_id == idCountry ? "selected" : "";
                    $("#bill_region_id").append('<option ' + selected + ' value="' + value.id +
                        '">' +
                        value.title + '</option>');
                });
            }
        });
    }

    function getBillAreaList(thisitem) {
        var idRegion = $('#bill_region_id').val();
        var cat_id = $('#cat_id').val();
        $('#bill_area_id').html('');
        $('#bill_area_id').html('<option value="">{{@Helper::language("choose_area_web")}}</option>');
        $.ajax({
            url: "{{ route('getarealist') }}",
            type: "POST",
            data: {
                id: idRegion,
                cat_id: cat_id,
                _token: '{{ csrf_token() }}'
            },
            dataType: 'json',
            success: function(result) {
                $('#bill_area_id').html('<option value="">{{@Helper::language("choose_area_web")}}</option>');
                $.each(result.sub, function(key, value) {
                    var selected = '';
                    selected = value.area_id == idRegion ? "selected" : "";
                    $("#bill_area_id").append('<option ' + selected + ' value="' + value.id +
                        '">' +
                        value.title + '</option>');
                });
            }
        });
    }

    function SelectedAddressChange(address_id) {

        action_url = "{{ route('selected-address') }}";
        var csrf = "{{ csrf_token() }}";
        $.ajax({
            url: action_url,
            data: {
                'address_id': address_id
            },
            headers: {
                'X-CSRF-TOKEN': csrf
            },
            type: "POST",

            beforeSend: function() {
                $(".loader").fadeIn();
                $('.loader').css("visibility", "visible");
            },
            success: function(response) {
                $('.loader').css("visibility", "hidden");
                var url = "{{route('checkout')}}";
                window.location.href = url;
            },
        });
    }


    $('#phone').on("input", function() {
        this.value = this.value.replace(/[^0-9\.]/g, '');
        $(this).val($(this).val().replace(/^\s+/g, ''));
    });

    $('#name').on("input", function() {
        console.log(this.value);
        this.value = this.value.replace(/[^a-zA-Z\s]/gi, '');
        $(this).val($(this).val().replace(/^\s+/g, ''));
    });
    var test = $("#addressNewForm").validate({
        // in 'rules' user have to specify all the constraints for respective fields

        rules: {
            name: {
                required :true,
                maxlength:40,
            },
            phone: {
                required: true,
                minlength: 8,
                maxlength: 15
            },

            country_id: "required",
            region_id: {
                required: true,
            },
            area_id: "required",
            address: "required",
            zip_code: "required",
            city: "required",
        },
        // in 'messages' user have to specify message as per rules
        messages: {
            name: {
                required:validation_name_required,
                maxlength:validation_name_max_required
            },
            phone: {
                required: validation_phone_required,
                minlength: validation_phone_minlength,
                minlength: validation_phone_maxlength,

            },
            country_id: validation_country_required,
            region_id: validation_region_required,
            area_id: validation_area_required,
            address: validation_address_required,
            zip_code: validation_zip_code_required,
            city: validation_city_required,
            
        },
        submitHandler: function() {
            var form_data = new FormData($('#addressNewForm')[0]);

            action_url = "{{ route('store-address') }}";
            var csrf = "{{ csrf_token() }}";
            $.ajax({
                url: action_url,
                data: form_data,
                headers: {
                    'X-CSRF-TOKEN': csrf
                },
                processData: false,
                contentType: false,
                type: "POST",
                dataType: 'json',
                beforeSend: function() {
                    $(".loader").fadeIn();
                    $('.loader').css("visibility", "visible");
                },
                success: function(response) {
                    $('.loader').css("visibility", "visible");
                    var url = "{{route('checkout')}}";
                    window.location.href = url;
                },
            });
        }
    });
    function placeOrder() {
        window.isPlacingOrder = true;

        var purchase_val = $("input[name='purchase_radio']:checked").val();
        var payment_method = $("input[name='payment-method']");
        var user_address_id = $("input[name='address_radio']");
        var store_location_radio = $("input[name='store_location_radio']");
        $("#user_address_error,#billing_address_error,#payment_method_error,#terms_conditions_error,#store_location_radio_error").text('').html('');
        var coupon_code_id = $("#coupon_code_id").val();
        var coupon_percentage = $("#coupon_percentage").val();

        // Rewards
        var reward_id = $("#reward_id").val();
        var conversion_rate = parseFloat($("#conversion_rate").val());
        var reward_points = parseFloat($("#reward_points").val());

        var delivery_charge = $("#inp-delivery-fee").val();
        var is_buy_now = $('#buy-now').val();
        var pvariant_Ids = $("input[name='pvariant_Ids[]']").val();
        var bogo_status = $("input[name='bogo_status[]']").val();
        var offer_status = $("input[name='offer_status[]']").val();
        var discount_amount = $("input[name='discount_amount[]']").val();
        var offer_type = $("input[name='offer_type[]']").val();
        var buy_quantity = $("input[name='buy_quantity[]']").val();
        var buy_discounted_price = $("input[name='buy_discounted_price']").val();
        var buy_org_price = $("input[name='buy_org_price']").val();

        var checkout_user_address = "{{ \Helper::language('checkout_user_address'); }}";
        var checkout_store_address = "{{ \Helper::language('checkout_store_address'); }}";
        var checkout_payment_error = "{{ \Helper::language('checkout_payment_error'); }}";
        var checkout_terms_conditions = "{{ \Helper::language('checkout_terms_conditions'); }}";

        // Gift order
        var gift_error_msg = "Gift Recipient is required";
        var gift_error_message ="Gift Message is required"
        var giftRecipient = $("#giftRecipient").val();
        var giftMessage = $("#giftMessage").val();

        var isGiftChecked = $("#userGift").is(":checked"); 
        var giftAmount=0; 

        if (isGiftChecked) {
            giftAmount=20;
            let hasError = false;

            if (!giftRecipient.trim()) {
                $("#gift_error").text(gift_error_msg).css('color', 'red');
                hasError = true;
            } else {
                $("#gift_error").text('');
            }


            if (!giftMessage.trim()) {
                $("#gift_error2").text(gift_error_message).css('color', 'red');
                hasError = true;
            } else {
                $("#gift_error2").text('');
            }

            if (hasError) {
                return false;
            }
        }

        // Same Address (for registered users check checkbox; for guest users, billing is always same as shipping)
        var isSameAddress = ($("#sameAddress").length && $("#sameAddress").is(":checkbox")) 
            ? $("#sameAddress").is(":checked") 
            : true;
      
        // Bill address Id
        var user_bill_address_id=$("#user_bill_address_id").val();

        var error = 0;
        var firstErrorElement = null;

        // 0. Contact Details Validation (Guest User)
        var isGuestClient = {{ $isGuestUser ? 'true' : 'false' }};
        if (isGuestClient) {
            $('#guest_email_error, #guest_phone_error').text('');
            var gEmail = $('#guest_email').length ? $('#guest_email').val().trim() : '';
            var gPhone = $('#guest_phone').length ? $('#guest_phone').val().trim() : '';
            var emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;

            if (!gEmail) {
                $('#guest_email_error').text(validation_email_required);
                if (!firstErrorElement) firstErrorElement = $('#guest_email');
                error++;
            } else if (!emailRegex.test(gEmail)) {
                $('#guest_email_error').text(validation_email);
                if (!firstErrorElement) firstErrorElement = $('#guest_email');
                error++;
            }

            if (!gPhone) {
                $('#guest_phone_error').text(validation_phone_required);
                if (!firstErrorElement) firstErrorElement = $('#guest_phone');
                error++;
            } else if (gPhone.length < 8) {
                $('#guest_phone_error').text(validation_phone_minlength);
                if (!firstErrorElement) firstErrorElement = $('#guest_phone');
                error++;
            }

            // Sync hidden userPhone for the order
            $('#userPhone').val(gPhone);
        } else {
            var userName = $('#userName').val();
            var userPhone = $('#userPhone').val();
            if (!userName) {
                Swal.fire({
                    icon: "warning",
                    title: "Missing Information",
                    text: "Please Update Profile Information before checking out!",
                    customClass: 
                    {
                        confirmButton: 'swal-custom-confirm',
                        popup: 'swal-small-popup'
                    }
                }).then(() => {
                    location.href = "{{ route('edit-profile') }}";
                });
                return false; 
            }
        }

        // 1. Delivery / Shipping Address Validation
        if (purchase_val == 1) {
            if (!user_address_id.is(":checked")) {
                $("#user_address_error").text(checkout_user_address);
                if (!firstErrorElement) firstErrorElement = $('#user_address_error');
                error++;
            } else {
                var checkedRadio = $('input[name="address_radio"]:checked');
                var hasLoc = checkedRadio.attr('data-has-location');
                if (hasLoc === '0' || hasLoc === 0) {
                    $("#user_address_error").text('Delivery location is not set on map for the selected address. Please click "Set on Map" or "Edit" to pin location.');
                    if (!firstErrorElement) firstErrorElement = checkedRadio.closest('.address-group');
                    error++;
                } else {
                    var servCheck = checkSelectedAddressServiceability(checkedRadio);
                    if (!servCheck.serviceable) {
                        showAddressServiceabilityError(servCheck.message);
                        if (!firstErrorElement) firstErrorElement = checkedRadio.closest('.address-group');
                        error++;
                    }
                }
            }
        } else {
            if (!store_location_radio.is(":checked")) {
                $("#store_location_radio_error").text(checkout_store_address);
                if (!firstErrorElement) firstErrorElement = $('#store_location_radio_error');
                error++;
            }
        }

        // 2. Billing Address Validation (if distinct billing address is selected)
        if (purchase_val == 1 && !isSameAddress && $('#billingAddressContainer').length > 0 && !$('#billingAddressContainer').hasClass('d-none')) {
            var billInput = $('#user_bill_address_id');
            if (!billInput.length || !billInput.val()) {
                $("#billing_address_error").text('Please add a billing address, or check "Same as shipping address" to continue.');
                if (!firstErrorElement) {
                    firstErrorElement = ($('#billingAddressContainer').length ? $('#billingAddressContainer') : $('#sameAddress').closest('.check-group'));
                }
                error++;
            } else {
                var billHasLoc = billInput.attr('data-has-location');
                if (billHasLoc === '0' || billHasLoc === 0) {
                    $("#billing_address_error").text('Selected billing address does not have a location set on the map. Please click "Set on Map" or "Edit" on your billing address before placing order.');
                    if (!firstErrorElement) firstErrorElement = $('#billingAddressContainer');
                    error++;
                }
            }
        }

        // 3. Payment Method Validation
        if (!payment_method.is(":checked")) {
            $("#payment_method_error").text(checkout_payment_error);
            if (!firstErrorElement) firstErrorElement = $('#payment_method_error');
            error++;
        }

        // 4. Terms and Conditions Validation
        if (!$("#terms_conditions").is(":checked")) {
            $("#terms_conditions_error").text(checkout_terms_conditions);
            if (!firstErrorElement) firstErrorElement = $('#terms_conditions_error');
            error++;
        }

        if (error != 0) {
            if (firstErrorElement && firstErrorElement.length) {
                if (firstErrorElement.closest('#shippingAddressScrollContainer').length) {
                    if (typeof scrollAddressIntoView === 'function') {
                        scrollAddressIntoView(firstErrorElement, true);
                    } else {
                        $('html, body').animate({
                            scrollTop: firstErrorElement.offset().top - 120
                        }, 500);
                    }
                } else {
                    $('html, body').animate({
                        scrollTop: firstErrorElement.offset().top - 120
                    }, 500);
                }
            }
            return false;
        }

        var user_address_id = $('input[name="address_radio"]:checked').val();
        var payment_method = $("input[name='payment-method']:checked").val();
        var store_location_radio = $("#store_id").val();
        var tax = "{{Helper::Settings('tax')}}";


        // Cart Discount 
        let discountFlag = parseFloat($("#discount_flag").val());
        let discountAmount = parseFloat($("#discount_amount").val());

        // Delivery 
        let grandTotalElement = document.getElementById('grand-total-amount');
        let couponAmount=document.getElementById('coupon_code_amount').value;
        let deliveryAmount=document.getElementById('inp-delivery-fee').value;

       if(!couponAmount)
       {
        couponAmount=0;
       }

        let currentTotal = parseAmount(grandTotalElement.innerText)- giftAmount - parseFloat(deliveryAmount)+parseFloat(couponAmount);

        var executeAjaxOrder = function(recaptchaToken) {
            $.ajax({
                type: "post",
                data: {
                    purchase_type: purchase_val,
                    user_address_id: user_address_id,
                    user_bill_address_id:user_bill_address_id,
                    isSameAddress:isSameAddress,
                    payment_method: payment_method,
                    store_location_id: store_location_radio,
                    coupon_code_id: coupon_code_id,
                    coupon_percentage: coupon_percentage,
                    reward_id:reward_id,
                    conversion_rate:conversion_rate,
                    reward_points:reward_points,
                    delivery_charge: delivery_charge,
                    tax: tax,
                    is_buy_now:is_buy_now,
                    pvariant_Ids:pvariant_Ids,
                    bogo_status:bogo_status,
                    offer_status:offer_status,
                    discount_amount:discount_amount,
                    offer_type:offer_type,
                    buy_quantity:buy_quantity,
                    buy_org_price:buy_org_price,
                    buy_discounted_price:buy_discounted_price,
                    giftRecipient:giftRecipient,
                    giftMessage:giftMessage,
                    giftAmount:giftAmount,
                    discountFlag:discountFlag,
                    discountAmount:discountAmount,
                    currentTotal:currentTotal,
                    mode: '{{ request("mode") }}',
                    guest_name: $('#userName').length ? $('#userName').val().trim() : '',
                    guest_email: $('#guest_email').length ? $('#guest_email').val().trim() : '',
                    guest_phone: $('#guest_phone').length ? $('#guest_phone').val().trim() : '',
                    guest_phone_code: $('#guest_phone_code').length ? $('#guest_phone_code').val() : '233',
                    'g-recaptcha-response': recaptchaToken || ''
                },
                url: "{{ route('storeCheckout') }}",
            beforeSend: function() {
                $(".loader").fadeIn();
                $('.loader').css("visibility", "visible");
            },
            success: function(response) {
                $('.loader').css("visibility", "hidden");
                if (response.error == true) {
                    if (response.type === 'recaptcha') {
                        Swal.fire({
                            icon: "error",
                            title: "Security Verification",
                            text: response.message || "Security check failed. Please refresh and try again.",
                        });
                        return false;
                    }
                    if (response.type === 'guest_email') {
                        // $('#guest_email_error').text(response.message);
                        var $gBox = $('#guest_email');
                        if (response.already_registered && typeof openInlineLoginModal === 'function') {
                            openInlineLoginModal($gBox.val().trim(), response.message);
                        } else if ($gBox.length) {
                            $('html, body').animate({
                                scrollTop: $gBox.offset().top - 120
                            }, 500);
                        }
                        return false;
                    }
                    if (response.type === 'guest_phone') {
                        // $('#guest_phone_error').text(response.message);
                        var $gBox = $('#guest_phone');
                        if (response.already_registered && typeof openInlineLoginModal === 'function') {
                            openInlineLoginModal($gBox.val().trim(), response.message);
                        } else if ($gBox.length) {
                            $('html, body').animate({
                                scrollTop: $gBox.offset().top - 120
                            }, 500);
                        }
                        return false;
                    }
                    if (response.type === 'billing_address') {
                        $("#billing_address_error").text(response.message);
                        var scrollTarget = $('#billingAddressContainer').length ? $('#billingAddressContainer') : $('#sameAddress').closest('.check-group');
                        if (scrollTarget.length) {
                            $('html, body').animate({
                                scrollTop: scrollTarget.offset().top - 120
                            }, 500);
                        }
                        return false;
                    }
                    if (response.type === 'daily_limit') {
                        Swal.fire({
                            icon: "warning",
                            title: "Daily Order Limit Reached",
                            text: response.message,
                            showCancelButton: true,
                            confirmButtonText: "Login / Register",
                            cancelButtonText: "Close",
                            customClass: {
                                confirmButton: 'swal-custom-confirm',
                                popup: 'swal-small-popup'
                            }
                        }).then((result) => {
                            if (result.isConfirmed) {
                                window.location.href = "{{ route('websitelogin') }}";
                            }
                        });
                        return false;
                    }
                    Swal.fire({
                        icon: response.type === 'address' ? "warning" : "error",
                        title: response.type === 'address' ? "Delivery Address Required" : "",
                        text: response.message,
                    }).then((result) => {
                        if (response.type === 'address') {
                            var $addr = $('input[name="address_radio"]:checked').closest('.address-group');
                            if ($addr.length) {
                                if (typeof scrollAddressIntoView === 'function') {
                                    scrollAddressIntoView($addr, true);
                                } else {
                                    $('html, body').animate({
                                        scrollTop: $addr.offset().top - 120
                                    }, 500);
                                }
                            }
                        } else if (result.isConfirmed) {
                            var redirectUrl = 'cart/';
                            window.location.href = redirectUrl;
                        }
                    });
                }
                if (response.success == true) {
                    if(payment_method == 1){
                        var redirectUrl = response.redirect_url;
                        window.location.href = redirectUrl;    
                    }else{
                        var redirectUrl = "{{ url('thankyou') }}/" + response.order_id + '/' + response.earnedpoints;
                        window.location.href = redirectUrl;
                    }
                }

            }
        });
    };

    if (typeof getReCaptchaToken === 'function') {
        getReCaptchaToken('checkout', function(token) {
            executeAjaxOrder(token);
        });
    } else {
        executeAjaxOrder('');
    }

    }
    window.isSelectedAddressServiceable = true;

    function checkSelectedAddressServiceability(radioEl) {
        if (!radioEl || !radioEl.length) {
            return { serviceable: true };
        }

        var attrServ = radioEl.attr('data-serviceable');
        var attrMsg = radioEl.attr('data-service-message');
        if (attrServ === '0' && attrMsg) {
            return {
                serviceable: false,
                message: attrMsg
            };
        }

        if (!window.allowedServiceLocations || !window.allowedServiceLocations.length) {
            return { serviceable: true };
        }

        var countryId = radioEl.attr('data-country-id');
        var countryName = (radioEl.attr('data-country-name') || '').trim();
        var regionId = radioEl.attr('data-region-id');
        var regionTitle = (radioEl.attr('data-region-title') || radioEl.attr('data-state') || '').trim();
        var areaId = radioEl.attr('data-area-id');
        var areaTitle = (radioEl.attr('data-area-title') || radioEl.attr('data-city') || '').trim();

        // 1. Country Check
        var matchedCountry = null;
        for (var i = 0; i < window.allowedServiceLocations.length; i++) {
            var c = window.allowedServiceLocations[i];
            if (countryId && String(c.id) === String(countryId)) {
                matchedCountry = c;
                break;
            }
            if (countryName && c.name && (countryName.toLowerCase() === c.name.toLowerCase() || countryName.toLowerCase().indexOf(c.name.toLowerCase()) !== -1 || c.name.toLowerCase().indexOf(countryName.toLowerCase()) !== -1)) {
                matchedCountry = c;
                break;
            }
        }

        var allowedCountriesList = window.allowedServiceLocations.map(function(x){ return x.name; }).join(', ');

        if (!matchedCountry) {
            return {
                serviceable: false,
                type: 'country',
                message: 'Delivery not available in ' + (countryName || 'this country') + '. Only Available in: ' + allowedCountriesList
            };
        }

        // 2. Region Check
        var matchedRegion = null;
        var regions = matchedCountry.regions || [];
        for (var j = 0; j < regions.length; j++) {
            var r = regions[j];
            if (regionId && String(r.id) === String(regionId)) {
                matchedRegion = r;
                break;
            }
            if (regionTitle && r.title && (regionTitle.toLowerCase() === r.title.toLowerCase() || regionTitle.toLowerCase().indexOf(r.title.toLowerCase()) !== -1 || r.title.toLowerCase().indexOf(regionTitle.toLowerCase()) !== -1)) {
                matchedRegion = r;
                break;
            }
        }

        var allowedRegionsList = regions.map(function(x){ return x.title; }).join(', ');

        if (!matchedRegion) {
            return {
                serviceable: false,
                type: 'region',
                country: matchedCountry,
                message: 'Delivery not available in ' + (regionTitle || 'this region') + '. Only Available in: ' + allowedRegionsList
            };
        }

        // 3. Area Check
        var matchedArea = null;
        var areas = matchedRegion.areas || [];
        for (var k = 0; k < areas.length; k++) {
            var a = areas[k];
            if (areaId && String(a.id) === String(areaId)) {
                matchedArea = a;
                break;
            }
            if (areaTitle && a.title && (areaTitle.toLowerCase() === a.title.toLowerCase() || areaTitle.toLowerCase().indexOf(a.title.toLowerCase()) !== -1 || areaTitle.toLowerCase().indexOf(areaTitle.toLowerCase()) !== -1)) {
                matchedArea = a;
                break;
            }
        }

        var allowedAreasList = areas.map(function(x){ return x.title; }).join(', ');

        if (!matchedArea) {
            return {
                serviceable: false,
                type: 'area',
                country: matchedCountry,
                region: matchedRegion,
                message: 'Delivery not available in ' + (areaTitle || 'this location') + '. Only Available in: ' + allowedAreasList
            };
        }

        return {
            serviceable: true,
            country: matchedCountry,
            region: matchedRegion,
            area: matchedArea
        };
    }

    function showAddressServiceabilityError(msg) {
        window.isSelectedAddressServiceable = false;
        $("#user_address_error").text(msg);
    }

    function clearAddressServiceabilityError() {
        window.isSelectedAddressServiceable = true;
        $("#user_address_error").text('');
    }

    $(document).ready(function() {
        var checkedRadio = $("input[name='address_radio']:checked");
        if (checkedRadio.length) {
            var user_address_id = checkedRadio.val();
            checkDeliveryAddressByArea(user_address_id);
        }

        // Listen for address change via radio button selection
        $(document).on('change', "input[name='address_radio']", function() {
            var selectedId = $(this).val();
            checkDeliveryAddressByArea(selectedId);
        });
    });

    function parseAmount(text) {
        return parseFloat(text.replace(/[^\d.-]/g, '')) || 0;
    }

    function checkDeliveryAddressByArea(user_address_id) {
        var purchase_type = $("input[name='purchase_radio']:checked").val() || $("input[name='purchase_radio']").val();
        var previousDeliveryFee = parseFloat($("#inp-delivery-fee").val()) || 0;

        // Check if selected address has map location
        var radioEl = $("#radioAddress" + user_address_id);
        if (!radioEl.length) {
            radioEl = $("input[name='address_radio']:checked");
        }

        var hasLoc = radioEl.attr('data-has-location');
        if (hasLoc === '0' || hasLoc === 0) {
            clearAddressServiceabilityError();
            $("#user_address_error").text('Delivery location is not set on map for the selected address. Please click "Set on Map" or "Edit" to pin location.');
            if (typeof scrollAddressIntoView === 'function') {
                scrollAddressIntoView(radioEl.closest('.address-group'), false);
            }
            return;
        }

        // Check serviceability of Country, Region, and Area
        var servCheck = checkSelectedAddressServiceability(radioEl);
        if (!servCheck.serviceable) {
            showAddressServiceabilityError(servCheck.message);

            $("#inp-delivery-fee").val(0);
            $("#delivery_fee").text("Not Available").addClass('text-danger');
            $("#delivery_charge").removeClass('delivery-display');
            $("#delivery_fee").removeClass('delivery-display');
            $("#delivery_li").show();

            let grandTotalElement = document.getElementById('grand-total-amount');
            let currentTotal = parseAmount(grandTotalElement.innerText) - previousDeliveryFee;
            $("#grand-total-amount").text(currentTotal.toFixed(2) + " {{Helper::Settings('currency_symbol')}}");
            $("#inp-grand-total-amount").val(currentTotal.toFixed(2));

            if (typeof scrollAddressIntoView === 'function') {
                scrollAddressIntoView(radioEl.closest('.address-group'), false);
            }
            return;
        }

        clearAddressServiceabilityError();
        $("#delivery_fee").removeClass('text-danger');

        if (purchase_type == 1) {
            var checked = $("#radioAddress" + user_address_id).prop("checked");
            if (!checked) {
                $("input[name='address_radio']").prop("checked", false);
                $("#radioAddress" + user_address_id).prop("checked", true);
            }

            var coupon_code_id = $("#coupon_code_id").val();
            var is_buy_now = $('#buy-now').val();
            var pvariant_Ids = $("input[name='pvariant_Ids[]']").val();
            var buy_quantity = $("input[name='buy_quantity[]']").val();
            let grandTotalElement = document.getElementById('grand-total-amount');
            let currentTotal = parseAmount(grandTotalElement.innerText);

            $.ajax({
                type: "post",
                data: {
                    user_address_id: user_address_id,
                    coupon_code_id: coupon_code_id,
                    is_buy_now: is_buy_now,
                    pvariant_Ids: pvariant_Ids,
                    buy_quantity: buy_quantity,
                    currentTotal: currentTotal,
                    previousDeliveryFee: previousDeliveryFee
                },
                url: "{{ route('userAreaTax') }}",
                success: function(response) {
                    if (response.serviceable === false || response.error) {
                        showAddressServiceabilityError(response.message || 'Delivery not available in selected location.');
                        $("#inp-delivery-fee").val(0);
                        $("#delivery_fee").text("Not Available").addClass('text-danger');
                        $("#delivery_charge").removeClass('delivery-display');
                        $("#delivery_fee").removeClass('delivery-display');
                        let grandTotal = parseFloat(response.grand_total_amount);
                        $("#grand-total-amount").text(grandTotal.toFixed(2) + " {{Helper::Settings('currency_symbol')}}");
                        $("#inp-grand-total-amount").val(grandTotal.toFixed(2));
                        $("#delivery_li").show();
                        return;
                    }

                    clearAddressServiceabilityError();
                    $("#delivery_fee").removeClass('text-danger');

                    if (response.coupon_code_price != "") {
                        $('#coupon_code_amount_text').text('-' + parseFloat(response.coupon_code_price || 0).toFixed(2) + " {{Helper::Settings('currency_symbol')}}");
                    }
                    let grandTotal = parseFloat(response.grand_total_amount);
                    let deliveryFee = parseFloat(response.delivery_fee);
                    if (deliveryFee > 0) {
                        $("#delivery_fee").text(deliveryFee.toFixed(2) + " {{Helper::Settings('currency_symbol')}}");
                        $("#delivery_charge").removeClass('delivery-display');
                        $("#delivery_fee").removeClass('delivery-display');
                    } else {
                        $("#delivery_fee").text("Yay! free delivery");
                    }

                    $("#inp-delivery-fee").val(deliveryFee);
                    $("#grand-total-amount").text(grandTotal.toFixed(2) + " {{Helper::Settings('currency_symbol')}}");
                    $("#inp-grand-total-amount").val(grandTotal.toFixed(2));
                    $("#delivery_li").show();
                }
            });
        }
    }

    function removeCartItem(variant_id, btnElement) {
        Swal.fire({
            text: "{{Helper::language('remove_cart_product')}}",
            showCancelButton: true,
            confirmButtonColor: "#fbb516",
            cancelButtonColor: "rgb(36, 36, 36)",
            confirmButtonText: "Yes",
            cancelButtonText: "No",
            customClass: {
                confirmButton: 'swal-custom-confirm',
                cancelButton: 'swal-custom-cancel'
            }

        }).then((result) => {
            if (result.isConfirmed) {
                const _token = $('meta[name="csrf-token"]').attr('content');
                const $itemRow = btnElement 
                    ? $(btnElement).closest('.cart-product-item, .single-product') 
                    : $('#qty_ince_' + variant_id).closest('.cart-product-item, .single-product');

                $.ajax({
                    type: "post",
                    data: {
                        variant_id: variant_id,
                        _token: _token
                    },
                    url: "{{ route('cartremove') }}",
                    success: function(response) {
                        const remainingItems = $(".cart-item-list:not(.free-item-section) .single-product").length - 1;

                        // Update floating & header cart counters
                        if (typeof response.cart_count !== 'undefined') {
                            $(".cart-item-total-count").html(response.cart_count);
                            $(".cart-item-total-count-floating").html(response.cart_count);
                            $("#cartCount").html(response.cart_count);
                        }

                        if (response.cart_count === 0 || response.empty || remainingItems <= 0) {
                            // If cart became empty, redirect to cart page where empty state is displayed
                            window.location.href = "{{ route('cart') }}";
                        } else {
                            // Smoothly remove item from DOM and recalculate all checkout totals & coupons
                            $itemRow.fadeOut(300, function() {
                                $(this).remove();

                                // Also remove corresponding free item if this was BOGO
                                const $freeRow = $('#free-item-row-' + variant_id);
                                if ($freeRow.length) {
                                    $freeRow.remove();
                                    const remainingFree = $('.free-product-item').length;
                                    $('#freeItemCount').val(remainingFree);
                                    if (remainingFree <= 0) {
                                        $('#free-items-section, .free-item-section').fadeOut(300, function() {
                                            $(this).remove();
                                        });
                                    } else {
                                        $('#free-items-count').text(remainingFree);
                                        $('#free-items-unit').text(remainingFree === 1 ? 'item' : 'items');
                                        $('#free-items-heading').html(
                                            'You have unlocked <span id="free-items-count">' + remainingFree + '</span> free <span id="free-items-unit">' + (remainingFree === 1 ? 'item' : 'items') + '</span>! <i class="fas fa-smile" style="font-size: 20px;"></i>'
                                        );
                                    }
                                }

                                updateCheckoutTotals(response);
                                if (typeof updateCartUI === 'function') {
                                    updateCartUI();
                                }
                            });
                        }
                    },
                    error: function() {
                        location.reload();
                    }
                });
            }
        });
    }

    $(document).ready(function() {
        $('#apply-coupon').on('click', function(e) {
            var coupon_code = $("#coupon").val();
            var user_address_id = $('input[name="address_radio"]:checked').val();
            var is_buy_now = $('#buy-now').val();
            var pvariant_Ids = $("input[name='pvariant_Ids[]']").val();
            var buy_quantity = $("input[name='buy_quantity[]']").val();
            var bogo_status = $("input[name='bogo_status[]']").val();
            var purchase_type = $("input[name='purchase_radio']:checked").val();
            var coupon_error_msg = "{{ \Helper::language('coupon_field_is_required'); }}"; 
            let grandTotalElement = document.getElementById('grand-total-amount');
            let currentTotal = parseAmount(grandTotalElement.innerText);

            const offerInputs = document.querySelectorAll('input[name="offer_status[]"]');
            const offer_status = Array.from(offerInputs).map(input => input.value);

            // Offer Check
            if(offer_status.includes('1') && coupon_code!='')
            {
                Swal.fire({
                        icon: 'warning',
                        title: 'Offer Already Applied',
                        text: "An existing offer is already applied to your cart. Promo codes cannot be used with other offers.",
                        customClass: 
                        {
                            confirmButton: 'swal-custom-confirm',
                            popup: 'swal-small-popup'
                        }
                    });
                    return false;
            }

            
            // Bogo check
            var freeItemCount=$("#freeItemCount").val();

            if (freeItemCount > 0  && coupon_code!='') {
                Swal.fire({
                    icon: 'warning',
                    title: 'BOGO Offer Already Applied',
                    text: 'An existing offer is already applied to your cart. Promo codes cannot be used with other offers.',
                     customClass: 
                    {
                        confirmButton: 'swal-custom-confirm',
                        popup: 'swal-small-popup'
                    }
                });
                return false;
            }


            // Delivery Fee remove from Total
            let deliveryFee = parseFloat(document.getElementById('inp-delivery-fee').value) || 0;
            currentTotal=currentTotal-deliveryFee;

            // Gift price remove from Total
            var isGiftChecked = $("#userGift").is(":checked"); 

            if(isGiftChecked)
            {
                currentTotal=currentTotal-20;
            }

            // Cart Discount
            var discountFlag = $("#discount_flag").val();
            if (discountFlag == '1') {
                Swal.fire({
                    icon: 'warning',
                    title: 'Cart Discount Already Applied',
                    text: 'A discount is already applied to your cart. You cannot apply a promo code.',
                    customClass: 
                    {
                        confirmButton: 'swal-custom-confirm',
                        popup: 'swal-small-popup'
                    }
                });
                return false;
            }

            if (coupon_code == "") {
                $("#coupon_error").text(coupon_error_msg).css('color', 'red');
                return false;
            }
            window.getReCaptchaToken('apply_coupon', function (recaptchaToken) {
                $.ajax({
                    type: "post",
                    data: {
                        coupon_code: coupon_code,
                        user_address_id: user_address_id,
                        is_buy_now: is_buy_now,
                        pvariant_Ids: pvariant_Ids,
                        buy_quantity: buy_quantity,
                        bogo_status:bogo_status,
                        purchase_type: purchase_type,
                        currentTotal:currentTotal,
                        'g-recaptcha-response': recaptchaToken
                    },
                    url: "{{ route('applyCoupon') }}",
                success: function(response) {
                    let deliveryFee = parseFloat(response.delivery_fee);
                    let grandTotal = parseFloat(response.grand_total_amount);

                    if(isGiftChecked)
                    {
                        grandTotal+=20;
                    }

                    if (response.code_id == "") {
                        $("#coupon_error").text(response.message).css('color', 'red');
                    } else {
                        $('#coupon_code_amount_text').text('-' + parseFloat(response.coupon_code_price || 0).toFixed(2) + " {{Helper::Settings('currency_symbol')}}");
                        $("#li-coupon").show();
                        $("#delivery_li").show();

                        if(deliveryFee>0)
                        {
                            $("#delivery_fee").text(deliveryFee.toFixed(2) + " {{Helper::Settings('currency_symbol')}}");
                            $("#delivery_charge").removeClass('delivery-display');
                            $("#delivery_fee").removeClass('delivery-display');
                        }
                        else
                        {
                            $("#delivery_fee").text("Yay! free delivery");
                        }
                        $("#inp-delivery-fee").val(deliveryFee);
                        $("#grand-total-amount").text((grandTotal.toFixed(2)) + " {{Helper::Settings('currency_symbol')}}");
                        $("#inp-grand-total-amount").val((grandTotal.toFixed(2)));
                        $(".loyalty-points-form-group").hide(); 
                        $("#coupon-success-box").show();

                        // *******
                        $("#coupon_applied").val("1");
                        $("#coupon_code").val(coupon_code);
                        // *******


                        $("#applied-code").text(coupon_code);
                        $("#coupon-saved-msg").html(`You just saved <strong>${parseFloat(response.coupon_code_price || 0).toFixed(2)} {{Helper::Settings('currency_symbol')}}</strong> on your order`);

                        $("#coupon_percentage").val(response.coupon_percentage);
                        $("#coupon_code_id").val(response.code_id);
                        $("#coupon_code_amount").val(parseFloat(response.coupon_code_price));
                        $("#coupon_min_amount").val(response.minimum_amount || 0);
                        $("#tax-amount").text(parseFloat(response.tax_amount || 0).toFixed(2) + " {{Helper::Settings('currency_symbol')}}");

                       Swal.fire({
                            icon: 'success',
                            title: `<span style="color: #FBB516; font-weight: bold;">${coupon_code}</span> Applied!`,
                            html: `Hurray! You saved <strong>${parseFloat(response.coupon_code_price || 0).toFixed(2)} {{Helper::Settings('currency_symbol')}}</strong> from this coupon.`,
                            showConfirmButton: false,
                            timer: 2000,
                            timerProgressBar: true,
                            customClass: {
                                confirmButton: 'swal-custom-confirm'
                            }
                        });

                    }
                }
            });
            });
        });
    });

    $(document).ready(function() {

        $(".radioPurchase").on("change", function() {
            $(".radioPurchase").removeAttr("checked", "checked");
            var val = $(this).attr("data-class");
            if (val == 'pickup-order-main') {
                var checkout_location_permission_message = "{{ \Helper::language('checkout_location_permission_message'); }}";
                navigator.permissions.query({ name: 'geolocation' })
                .then(permissionStatus => {
                    if (permissionStatus.state === 'granted') {
                        // User has allowed location access
                        $(".location-permission").show();
                        $(".store_na").hide();
                    } else if (permissionStatus.state === 'denied' || permissionStatus.state === 'prompt') {
                        Swal.fire({
                            text: checkout_location_permission_message,
                        });
                        // User has denied location access
                        $(".location-permission").hide();
                        $(".store_na").show();
                        return false;                       
                    } 
                })
                .catch(error => {
                    console.error('Error getting permission status:', error);
                });

                $("#delivery_li").hide();
                $(".momo-pay, .card-pay").hide().prop('checked', false);
                var inp_delivery_fee = $("#inp-delivery-fee").val();
                if (inp_delivery_fee != '') {
                    var inp_grand_total_amount = $("#inp-grand-total-amount").val();
                    var grand_total_amount = (inp_grand_total_amount - inp_delivery_fee);
                        grand_total_amount =  parseFloat(grand_total_amount).toFixed(2);
                    $("#grand-total-amount").text(grand_total_amount + " {{Helper::Settings('currency_symbol')}}");
                }
                $(".contact-information").hide();
                $(".store-contact-information").show();
            } else {
                $(".momo-pay, .card-pay").show();
                $(".contact-information").show();
                $(".store-contact-information").hide();
            }

            $(this).attr("checked", "checked");
        });
    });

    function getStoreAddress(storeId) {
        $("#store_id").val(storeId);
    }

    
</script>

{{-- Gift --}}
<script>
    $(document).ready(function(){
        $('#userGift').change(function() {
            if($(this).is(':checked')) {
                $('#giftDiv').removeClass('d-none'); 
            } else {
                $('#giftDiv').addClass('d-none'); 
                $('#giftRecipient').val('');  
                $('#giftMessage').val('');  
                $('#gift_error').text('');
            }
        });
    });

</script>

{{-- sames address --}}
<script>
    document.addEventListener("DOMContentLoaded", function () {
        const sameAddressCheckbox = document.getElementById('sameAddress');
        const billingContainer = document.getElementById('billingAddressContainer');
        const addBillBtn = document.querySelector('.add_new_bill_address_div');

        function toggleBillingAddress() {
            if (!sameAddressCheckbox) return;
            const isSame = sameAddressCheckbox.type === 'checkbox' ? sameAddressCheckbox.checked : (sameAddressCheckbox.value == '1');
            const hasBilling = billingContainer && (billingContainer.querySelector('input[name="user_bill_address_id"]') !== null || billingContainer.querySelector('.address-group') !== null);

            if (isSame) {
                if (billingContainer) billingContainer.style.display = 'none';
                if (addBillBtn) {
                    addBillBtn.classList.add('invisible');
                    addBillBtn.style.setProperty('pointer-events', 'none', 'important');
                    addBillBtn.style.setProperty('opacity', '0', 'important');
                    addBillBtn.setAttribute('aria-hidden', 'true');
                    addBillBtn.setAttribute('tabindex', '-1');
                }
                $('#billAddressEditForm').addClass('d-none');
                $('#billing_address_error').empty();
            } else {
                if (billingContainer) billingContainer.style.display = 'block';
                if (addBillBtn) {
                    if (hasBilling) {
                        addBillBtn.classList.add('invisible');
                        addBillBtn.style.setProperty('pointer-events', 'none', 'important');
                        addBillBtn.style.setProperty('opacity', '0', 'important');
                        addBillBtn.setAttribute('aria-hidden', 'true');
                        addBillBtn.setAttribute('tabindex', '-1');
                    } else {
                        addBillBtn.classList.remove('invisible');
                        addBillBtn.classList.remove('d-none');
                        addBillBtn.style.removeProperty('pointer-events');
                        addBillBtn.style.removeProperty('opacity');
                        addBillBtn.style.removeProperty('display');
                        addBillBtn.removeAttribute('aria-hidden');
                        addBillBtn.removeAttribute('tabindex');
                    }
                }
            }
        }

        if (sameAddressCheckbox) {
            toggleBillingAddress();
            sameAddressCheckbox.addEventListener('change', toggleBillingAddress);
        }

        window.toggleBillingAddress = toggleBillingAddress;
    });
</script>

<!-- Gift card Charges -->
<script>
        document.addEventListener('DOMContentLoaded', function () {
            const giftCheckbox = document.getElementById('userGift');
            const giftDiv = document.getElementById('giftDiv');
            const giftChargeLi = document.getElementById('gift_charge_li');
            const grandTotalElement = document.getElementById('grand-total-amount');
            const grandTotalInput = document.getElementById('inp-grand-total-amount');
    
            const giftCharge = 20.00;
    
            function parseAmount(text) {
                return parseFloat(text.replace(/[^\d.-]/g, '')) || 0;
            }
    
            function formatAmount(amount) {
                return amount.toFixed(2) + ' GH₵';
            }
    
            giftCheckbox.addEventListener('change', function () {
                let currentTotal = parseAmount(grandTotalElement.innerText);
    
                if (this.checked) {
                    giftDiv.classList.remove('d-none');
                    giftChargeLi.style.display = 'flex';
    
                    currentTotal += giftCharge;
                } else {
                    giftDiv.classList.add('d-none');
                    giftChargeLi.style.display = 'none';
    
                    currentTotal -= giftCharge;
                }
    
                grandTotalElement.innerText = formatAmount(currentTotal);
                grandTotalInput.value = currentTotal.toFixed(2);
            });
        });
</script>


{{-- Cart Increment with Debounce & Optimistic UI --}}
<script>
    var checkoutDebounceTimers = {};

    function quntityIncreaseOrDecrease(product_id, variantId, type, is_offer, btnElement) {
        const isBuyNow = $('#buy-now').val() == '1';
        let qtyInput = $("#qty_ince_" + variantId);
        if (!qtyInput.length) return false;

        let currentQty = parseInt(qtyInput.val()) || 1;
        let prevQty = currentQty;

        let $btn = $(btnElement);
        let maxStock = parseInt($btn.attr('data-available-qty') || qtyInput.attr('data-available-qty') || $btn.data('available-qty') || qtyInput.data('available-qty'));

        if (type === 'incr') {
            if (!isNaN(maxStock) && maxStock > 0 && currentQty >= maxStock) {
                qtyInput.val(maxStock);
                if (typeof Swal !== 'undefined') {
                    Swal.fire({
                        icon: 'warning',
                        title: 'Stock Limit',
                        text: 'Only ' + maxStock + ' item(s) available in stock.',
                        confirmButtonColor: '#fbb516'
                    });
                }
                return false;
            }
            currentQty += 1;
            if (!isNaN(maxStock) && maxStock > 0 && currentQty > maxStock) {
                currentQty = maxStock;
            }
        } else if (type === 'desc') {
            if (currentQty <= 1) return false;
            currentQty -= 1;
        }

        // 1. Instant Optimistic UI Update - NO LAG, NO DISABLED STATE!
        qtyInput.val(currentQty);
        qtyInput.closest('.single-product').find("input[name='buy_quantity[]']").val(currentQty);
        if ($('#free-qty-' + variantId).length) {
            $('#free-qty-' + variantId).text(currentQty);
        }
        if (typeof window.updateMiniCartQty === 'function') {
            window.updateMiniCartQty(variantId, currentQty);
        }

        // 2. Instant Local Totals Update (recalculates subtotal, discount, coupon, tax immediately)
        updateCheckoutTotals();

        // 3. Clear any pending debounce timer for this variant
        if (checkoutDebounceTimers[variantId]) {
            clearTimeout(checkoutDebounceTimers[variantId]);
        }

        // 4. Send request after 400ms from the LAST click
        checkoutDebounceTimers[variantId] = setTimeout(function () {
            const finalQty = parseInt($("#qty_ince_" + variantId).val()) || currentQty;
            const _token = $('meta[name="csrf-token"]').attr('content');

            if (isBuyNow) {
                // Update Buy Now session quantity
                $.post({
                    url: '{{ url("/buy-now/update-quantity") }}',
                    data: {
                        quantity: finalQty,
                        _token: _token
                    },
                    success: function (response) {
                        if (response.status && response.success === 'true') {
                            if (response.available_qty !== undefined) {
                                $btn.attr('data-available-qty', response.available_qty).data('available-qty', response.available_qty);
                                qtyInput.attr('data-available-qty', response.available_qty).data('available-qty', response.available_qty);
                            }
                            if (response.capped) {
                                $("#qty_ince_" + variantId).val(response.capped_quantity);
                                qtyInput.closest('.single-product').find("input[name='buy_quantity[]']").val(response.capped_quantity);
                                if (typeof window.updateMiniCartQty === 'function') {
                                    window.updateMiniCartQty(variantId, response.capped_quantity);
                                }
                                if (typeof Swal !== 'undefined') {
                                    Swal.fire({
                                        icon: 'warning',
                                        title: 'Stock Limit',
                                        text: response.message || ('Only ' + response.available_qty + ' item(s) available in stock.'),
                                        confirmButtonColor: '#fbb516'
                                    });
                                }
                            }
                            updateCheckoutTotals(response);
                            if (typeof updateCartUI === 'function') {
                                updateCartUI();
                            }
                        } else {
                            if (response.available_qty !== undefined) {
                                $("#qty_ince_" + variantId).val(response.available_qty);
                                qtyInput.closest('.single-product').find("input[name='buy_quantity[]']").val(response.available_qty);
                                if (typeof window.updateMiniCartQty === 'function') {
                                    window.updateMiniCartQty(variantId, response.available_qty);
                                }
                                updateCheckoutTotals();
                            } else {
                                $("#qty_ince_" + variantId).val(prevQty);
                                qtyInput.closest('.single-product').find("input[name='buy_quantity[]']").val(prevQty);
                                if (typeof window.updateMiniCartQty === 'function') {
                                    window.updateMiniCartQty(variantId, prevQty);
                                }
                                updateCheckoutTotals();
                            }
                            if (typeof Swal !== 'undefined') {
                                Swal.fire({
                                    icon: 'warning',
                                    title: 'Stock Limit',
                                    text: response.message || 'Unable to update quantity',
                                    confirmButtonColor: '#fbb516'
                                });
                            } else {
                                alert(response.message || 'Unable to update quantity');
                            }
                        }
                    },
                    error: function() {
                        $("#qty_ince_" + variantId).val(prevQty);
                        qtyInput.closest('.single-product').find("input[name='buy_quantity[]']").val(prevQty);
                        if (typeof window.updateMiniCartQty === 'function') {
                            window.updateMiniCartQty(variantId, prevQty);
                        }
                        updateCheckoutTotals();
                    }
                });
            } else {
                // Update Cart item
                $.ajax({
                    type: "POST",
                    url: "{{ route('cartincrement') }}",
                    data: {
                        product_id: product_id,
                        quantity: finalQty,
                        variantId: variantId,
                        offer_status: is_offer,
                        _token: _token
                    },
                    success: function (response) {
                        if (response.success === "true") {
                            if (response.available_qty !== undefined) {
                                $btn.attr('data-available-qty', response.available_qty).data('available-qty', response.available_qty);
                                qtyInput.attr('data-available-qty', response.available_qty).data('available-qty', response.available_qty);
                            }
                            if (response.capped) {
                                $("#qty_ince_" + variantId).val(response.capped_quantity);
                                qtyInput.closest('.single-product').find("input[name='buy_quantity[]']").val(response.capped_quantity);
                                if (typeof window.updateMiniCartQty === 'function') {
                                    window.updateMiniCartQty(variantId, response.capped_quantity);
                                }
                                if (typeof Swal !== 'undefined') {
                                    Swal.fire({
                                        icon: 'warning',
                                        title: 'Stock Limit',
                                        text: response.message || ('Only ' + response.available_qty + ' item(s) available in stock.'),
                                        confirmButtonColor: '#fbb516'
                                    });
                                }
                            }
                            updateCheckoutTotals(response);
                            if (typeof updateCartUI === 'function') {
                                updateCartUI();
                            }
                        } else {
                            if (response.available_qty !== undefined) {
                                $("#qty_ince_" + variantId).val(response.available_qty);
                                qtyInput.closest('.single-product').find("input[name='buy_quantity[]']").val(response.available_qty);
                                if (typeof window.updateMiniCartQty === 'function') {
                                    window.updateMiniCartQty(variantId, response.available_qty);
                                }
                                updateCheckoutTotals();
                            } else {
                                $("#qty_ince_" + variantId).val(prevQty);
                                qtyInput.closest('.single-product').find("input[name='buy_quantity[]']").val(prevQty);
                                if (typeof window.updateMiniCartQty === 'function') {
                                    window.updateMiniCartQty(variantId, prevQty);
                                }
                                updateCheckoutTotals();
                            }
                            if (typeof Swal !== 'undefined') {
                                Swal.fire({
                                    icon: 'warning',
                                    title: 'Stock Limit',
                                    text: response.message || 'Unable to update quantity',
                                    confirmButtonColor: '#fbb516'
                                });
                            }
                        }
                    },
                    error: function() {
                        $("#qty_ince_" + variantId).val(prevQty);
                        qtyInput.closest('.single-product').find("input[name='buy_quantity[]']").val(prevQty);
                        if (typeof window.updateMiniCartQty === 'function') {
                            window.updateMiniCartQty(variantId, prevQty);
                        }
                        updateCheckoutTotals();
                    }
                });
            }
        }, 400);
    }

    /**
     * Update DOM with new totals from AJAX response (no page reload)
     */
    function updateCheckoutTotals(response) {
        const currencySymbol = '{{ Helper::Settings("currency_symbol") }}';
        const taxPercent = parseFloat('{{ Helper::Settings("tax") }}') || 0;

        // --- Recalculate per-item line totals from DOM ---
        let totalOriginal = 0;
        let totalDiscounted = 0;
        let totalQty = 0;

        $(".cart-item-list:not(.free-item-section) .single-product").each(function () {
            const $item = $(this);
            const variantId = $item.find("input[name='pvariant_Ids[]']").val();
            const qty = parseInt($item.find(".counters__input").val()) || 0;
            const orgPrice = parseFloat($item.find("input[name='buy_org_price']").val()) || 0;
            const discPrice = parseFloat($item.find("input[name='buy_discounted_price']").val()) || 0;

            const offerStatus = parseInt($item.find("input[name='offer_status[]']").val()) || 0;
            const offerType = $item.find("input[name='offer_type[]']").val();
            const discountAmt = parseFloat($item.find("input[name='discount_amount[]']").val()) || 0;
            const isBogo = parseInt($item.find("input[name='bogo_status[]']").val()) || 0;

            // Sync Free item quantity if BOGO product
            if (isBogo && variantId && $('#free-qty-' + variantId).length) {
                $('#free-qty-' + variantId).text(qty);
            }

            let lineOriginal = orgPrice * qty;
            let lineDiscount = lineOriginal;

            if (!isBogo && offerStatus) {
                if (offerType === 'flat') {
                    lineDiscount = Math.max(0, lineOriginal - (discountAmt * qty));
                } else if (offerType === 'percentage') {
                    lineDiscount = Math.max(0, lineOriginal - (lineOriginal * discountAmt / 100));
                }
            } else if (discPrice && discPrice != 0) {
                lineDiscount = discPrice * qty;
            }

            const effectiveQty = isBogo ? (qty * 2) : qty;
            totalQty += effectiveQty;
            totalOriginal += lineOriginal;
            totalDiscounted += lineDiscount;
        });

        // --- Update basket quantity ---
        $('#basket_quantity').val(totalQty);

        // Update "Price Details (X items)" heading
        $(".price-detail h6").first().html(
            '{{ @Helper::language("price_detail_label") }}' + '( ' + totalQty + ' {{ @Helper::language("items") }})'
        );
        if ($('#basket_total').length) {
            $('#basket_total').html('Basket Total ( ' + totalQty + ' items)');
        }

        // --- Update price summary section ---
        const mrpDiscount = totalOriginal - totalDiscounted;
        let effectiveOriginal = totalOriginal;
        let effectiveDiscount = mrpDiscount;
        if (response && response.total_products_price !== undefined) {
            effectiveOriginal = parseFloat(response.total_products_price) || totalOriginal;
        }
        if (response && response.total_discount_price !== undefined) {
            effectiveDiscount = parseFloat(response.total_discount_price) || mrpDiscount;
        }
        const baseTotal = Math.max(0, effectiveOriginal - effectiveDiscount);

        // Update Total MRP
        const $mrpSpan = $("#total-mrp-amount").length ? $("#total-mrp-amount") : $(".cart-total-summary").find("li").first().find("span").last();
        $mrpSpan.text(effectiveOriginal.toFixed(2) + ' ' + currencySymbol);

        // Update Discount on MRP
        if (effectiveDiscount > 0) {
            $("#li-discount-on-mrp").show();
            $("#discount-on-mrp-amount").text('- ' + effectiveDiscount.toFixed(2) + ' ' + currencySymbol);
            $(".cart-total-summary li").each(function () {
                if ($(this).text().indexOf('Discount on MRP') !== -1) {
                    $(this).show();
                    $(this).find(".discounted, span:last").text('- ' + effectiveDiscount.toFixed(2) + ' ' + currencySymbol);
                }
            });
            $(".cart-discount").text('- ' + effectiveDiscount.toFixed(2) + ' ' + currencySymbol);
        } else {
            $("#li-discount-on-mrp").hide();
            $("#discount-on-mrp-amount").text('0.00 ' + currencySymbol);
            $(".cart-total-summary li").each(function () {
                if ($(this).text().indexOf('Discount on MRP') !== -1) {
                    $(this).hide();
                }
            });
            $(".cart-discount").text('0.00 ' + currencySymbol);
        }

        if ($(".cart-total-summary .cart-final-price").length) {
            $(".cart-total-summary .cart-final-price").text(totalDiscounted.toFixed(2) + ' ' + currencySymbol);
        }

        // --- Coupon discount recalculation ---
        let couponAmount = 0;
        const isCouponApplied = $("#coupon_applied").val() === "1" && $("#coupon_code_id").val() !== "";
        if (isCouponApplied) {
            const couponMinAmount = parseFloat($("#coupon_min_amount").val()) || 0;
            if (couponMinAmount > 0 && baseTotal < couponMinAmount) {
                // Cart dropped below required minimum amount for this coupon
                Swal.fire({
                    icon: 'warning',
                    title: 'Coupon Removed',
                    text: 'Cart amount dropped below the minimum required (' + couponMinAmount.toFixed(2) + ' ' + currencySymbol + ') for this coupon.',
                    timer: 3000,
                    timerProgressBar: true
                });
                $('#clear-coupon').hide(); 
                $('#coupon-success-box').hide();
                $('.loyalty-points-form-group').show();
                $('#li-coupon').hide();
                $("#coupon_code_id").val("");
                $("#coupon_percentage").val("");
                $("#coupon_code_amount").val("");
                $("#coupon_min_amount").val("");
                $("#coupon_applied").val("");
                $("#coupon_code").val('');
                $("#coupon").val('');
                couponAmount = 0;
            } else {
                const couponPercentage = parseFloat($("#coupon_percentage").val()) || 0;
                if (couponPercentage > 0) {
                    couponAmount = (couponPercentage / 100) * baseTotal;
                    couponAmount = Math.round(couponAmount * 100) / 100;
                    $("#coupon_code_amount").val(couponAmount.toFixed(2));
                    $("#coupon_code_amount_text").text('-' + couponAmount.toFixed(2) + ' ' + currencySymbol);
                    $("#coupon-saved-msg").html('You just saved <strong>' + couponAmount.toFixed(2) + ' ' + currencySymbol + '</strong> on your order');
                } else {
                    couponAmount = parseFloat($("#coupon_code_amount").val()) || 0;
                }
            }
        }

        // Reward discount
        const rewardAmount = parseFloat($('#reward_discount_applied').val()) || 0;

        // --- Tax ---
        // Tax is calculated on base amount after coupon/reward discount
        const taxableBase = Math.max(0, baseTotal - couponAmount - rewardAmount);
        let taxAmount = 0;
        if (taxPercent > 0) {
            taxAmount = (taxPercent / 100) * taxableBase;
            taxAmount = Math.round(taxAmount * 100) / 100;
            $('#tax-amount').text(taxAmount.toFixed(2) + ' ' + currencySymbol);
        }

        // --- Grand Total (taxableBase + tax + delivery + gift) ---
        let grandTotal = taxableBase + taxAmount;

        // Delivery fee
        const deliveryFee = parseFloat($('#inp-delivery-fee').val()) || 0;
        if (deliveryFee > 0) {
            grandTotal += deliveryFee;
        }

        // Gift card charge
        const giftChecked = $('#userGift').is(':checked');
        if (giftChecked) {
            grandTotal += 20;
        }

        grandTotal = Math.max(0, grandTotal);

        // Update grand total display & hidden inputs
        $('#grand-total-amount').text(grandTotal.toFixed(2) + ' ' + currencySymbol);
        $('#inp-grand-total-amount').val(grandTotal.toFixed(2));
        $('#base_total').val(baseTotal.toFixed(2));
    }
</script>

{{-- rewards --}}
<script>
  function toggleRewardSection() {
    const section = document.getElementById("rewardSection");
    const header = document.querySelector(".collapsible-header");

    if (section.style.display === "none" || section.style.display === "") {
      section.style.display = "block";
      header.innerHTML = "▼ Apply Reward Points";
    } else {
      section.style.display = "none";
      header.innerHTML = "▶ Apply Reward Points";
    }
  }

  function calculateAmount() {
    $("#amountDisplay").show();
    const maxPoints = {{ $totalPoints }};
    const conversionRate = {{ $loyaltyInfo ? $loyaltyInfo->redeem_ghs_value / $loyaltyInfo->points_per_ghs : 0 }};
    const currencySymbol = `{{ Helper::Settings('currency_symbol') }}`;

    const pointsInput = document.getElementById('points').value;
    let points = parseFloat(pointsInput);

    if (isNaN(points) || points < 0) {
      points = 0;
    } else if (points > maxPoints) {
      points = maxPoints;
      document.getElementById('points').value = maxPoints; 
    }

    const amount = points * conversionRate;

    document.getElementById('amountDisplay').textContent = `equals to ${currencySymbol} ${amount.toFixed(2)}`;
  }
</script>

{{-- Apply reward Points --}}
<script>
    function applyReward()
    {
          var reward_points = $("#points").val();
            var user_address_id = $('input[name="address_radio"]:checked').val();
            var is_buy_now = $('#buy-now').val();
            var pvariant_Ids = $("input[name='pvariant_Ids[]']").val();
            var buy_quantity = $("input[name='buy_quantity[]']").val();
            var purchase_type = $("input[name='purchase_radio']:checked").val();
            var reward_error_msg = "Reward Points Field is required"; 
            let grandTotalElement = document.getElementById('grand-total-amount');
            let currentTotal = parseAmount(grandTotalElement.innerText);
            
            // Delivery Fee remove from Total
            let deliveryFee = parseFloat(document.getElementById('inp-delivery-fee').value) || 0;
            currentTotal=currentTotal-deliveryFee;

            // Gift price remove from Total
            var isGiftChecked = $("#userGift").is(":checked"); 

            if(isGiftChecked)
            {
                currentTotal=currentTotal-20;
            }

            if (reward_points === "" || parseFloat(reward_points) <= 0) {
                $("#reward_error").text("Reward points must be greater than 0").css('color', 'red');
                return false;
            }

             // Cart Discount
            var discountFlag = $("#discount_flag").val();
            if (discountFlag == '1') {
                Swal.fire({
                    icon: 'warning',
                    title: 'Cart Discount Already Applied',
                    text: 'A discount is already applied to your cart. You cannot apply reward Points.',
                    customClass: 
                    {
                        confirmButton: 'swal-custom-confirm',
                        popup: 'swal-small-popup'
                    }
                });
                return false;
            }

            $.ajax({
                type: "post",
                data: {
                    reward_points: reward_points,
                    user_address_id: user_address_id,
                    is_buy_now: is_buy_now,
                    pvariant_Ids: pvariant_Ids,
                    buy_quantity: buy_quantity,
                    purchase_type: purchase_type,
                    currentTotal:currentTotal,
                },
                url: "{{ route('applyReward') }}",
                success: function(response) {
                    let deliveryFee = parseFloat(response.delivery_fee);
                    let grandTotal = parseFloat(response.grand_total_amount);

                    if(isGiftChecked)
                    {
                        grandTotal+=20;
                    }

                    if (response.reward_id == "") {
                        $("#reward_error").text(response.message).css('color', 'red');
                    } else {
                        $('#reward_amount_text').text('-' + parseFloat(response.rewardAmount || 0).toFixed(2) + " {{Helper::Settings('currency_symbol')}}");
                        $("#li-reward").show();
                        $("#delivery_li").show();

                        if(deliveryFee>0)
                        {
                            $("#delivery_fee").text(deliveryFee.toFixed(2) + " {{Helper::Settings('currency_symbol')}}");
                            $("#delivery_charge").removeClass('delivery-display');
                            $("#delivery_fee").removeClass('delivery-display');
                        }
                        else
                        {
                            $("#delivery_fee").text("Yay! free delivery");
                        }
                        $("#inp-delivery-fee").val(deliveryFee.toFixed(2));

                        $("#grand-total-amount").text((grandTotal.toFixed(2)) + " {{Helper::Settings('currency_symbol')}}");
                        $("#inp-grand-total-amount").val((grandTotal.toFixed(2)));

                        // ********
                        $("#reward_applied").val("1");
                        $("#reward_discount_applied").val(response.rewardAmount);
                        // ********
                        $("#reward-button").hide();
                        $("#amountDisplay").hide();
                        $('#clear-display').show();
                        $("#clear-reward").show();
                        $("#conversion_rate").val(response.conversionRate);
                        $("#reward_id").val(response.reward_id);
                        $("#reward_points").val(parseFloat(response.reward));
                        $("#tax-amount").text(parseFloat(response.tax_amount || 0).toFixed(2) + " {{Helper::Settings('currency_symbol')}}");

                        $(".calculation-container").hide();
                        $("#reward-button").hide();
                        $("#reward-success-box").show();
                        $("#reward-success-text").text(parseInt(reward_points) + " Reward Points Redeemed");
                    }   
                }
            });
    }
</script>

<script>
        function isNumberKey(evt) {
            var keyCode = (evt.which) ? evt.which : evt.keyCode;
            if ((keyCode < 65 || keyCode > 90) && (keyCode < 97 || keyCode > 123) && keyCode != 32)

                return false;
            return true;
        }
</script>

{{-- Basket Total --}}
<script>
    let basket_quantity=document.getElementById('basket_quantity').value;
    let basket_total=document.getElementById('basket_total');

    basket_total.innerHTML=`Basket Total ( ${basket_quantity} items)`
</script>

<script>
    let hasMovedToCart = false;
    window.isPlacingOrder = window.isPlacingOrder || false;

    // Detect reload (type = "reload")
    const navEntry = performance.getEntriesByType("navigation")[0];
    const isReload = navEntry?.type === "reload";

    // Skip this page load from triggering beacon
    if (!isReload) {
        sessionStorage.setItem('buyNowInitialLoad', 'false');
    }

    function moveBuyNowToCartSafely(reason = '') {
        const alreadyMoved = sessionStorage.getItem('buyNowMoved') === 'true';
        const isInitialLoad = sessionStorage.getItem('buyNowInitialLoad') === 'false';

        if (window.isPlacingOrder || hasMovedToCart || alreadyMoved || isReload || !isInitialLoad) {
            return;
        }

        const data = new FormData();
        data.append('source', 'beacon');

        // Send after 100–200ms delay
        setTimeout(() => {
            navigator.sendBeacon("{{ url('/move-buy-now-to-cart') }}", data);
            hasMovedToCart = true;
            sessionStorage.setItem('buyNowMoved', 'true');
        }, 200);
    }

    // Disabled auto-move of Buy Now product to cart on page leave/tab switch
    // window.addEventListener('beforeunload', () => moveBuyNowToCartSafely('beforeunload'));
    // document.addEventListener('visibilitychange', () => {
    //     if (document.visibilityState === 'hidden') {
    //         moveBuyNowToCartSafely('visibilitychange');
    //     }
    // });
</script>

<script>
    // const navEntry = performance.getEntriesByType("navigation")[0];
    // if (navEntry?.type === "reload") {
    //     document.getElementById('page_reload_flag').value = '1';
    // }
</script>

<script>
    // Closing the reward close
        function applyCouponAgain(couponCode) {
            let user_address_id = $('input[name="address_radio"]:checked').val();
            let is_buy_now = $('#buy-now').val();
            let pvariant_Ids = $("input[name='pvariant_Ids[]']").val();
            let buy_quantity = $("input[name='buy_quantity[]']").val();
            let purchase_type = $("input[name='purchase_radio']:checked").val();
         
            let grandTotal = document.getElementById('base_total');
            let currentTotal = parseFloat(grandTotal.value);

            // Delivery Fee remove from Total
            let deliveryFee = parseFloat(document.getElementById('inp-delivery-fee').value) || 0;

            // Gift
            var isGiftChecked = $("#userGift").is(":checked"); 

            window.getReCaptchaToken('apply_coupon', function (recaptchaToken) {
                $.ajax({
                    type: "post",
                    data: {
                        coupon_code: couponCode,
                        user_address_id: user_address_id,
                        is_buy_now: is_buy_now,
                        pvariant_Ids: pvariant_Ids,
                        buy_quantity: buy_quantity,
                        purchase_type: purchase_type,
                        currentTotal: currentTotal,
                        'g-recaptcha-response': recaptchaToken
                    },
                    url: "{{ route('applyCoupon') }}",
                    success: function(response) {
                        let deliveryFee = parseFloat(response.delivery_fee);
                        let grandTotal = parseFloat(response.grand_total_amount);

                        if(isGiftChecked)
                        {
                            grandTotal+=20;
                        }

                        if (response.code_id != "") {
                            if(deliveryFee>0)
                            {
                                $("#delivery_fee").text(deliveryFee.toFixed(2) + " {{Helper::Settings('currency_symbol')}}");
                                $("#delivery_charge").removeClass('delivery-display');
                                $("#delivery_fee").removeClass('delivery-display');
                            }
                            else
                            {
                                $("#delivery_fee").text("Yay! free delivery");
                            }
                            $("#inp-delivery-fee").val(deliveryFee);

                            $("#coupon_applied").val("1");
                            $("#coupon_code").val(couponCode);

                            $("#coupon_code_amount_text").text('-' + parseFloat(response.coupon_code_price || 0).toFixed(2) + " {{Helper::Settings('currency_symbol')}}");
                            $("#grand-total-amount").text((grandTotal.toFixed(2)) + " {{Helper::Settings('currency_symbol')}}");
                            $("#inp-grand-total-amount").val((grandTotal.toFixed(2)));
                            $("#coupon_percentage").val(response.coupon_percentage);
                            $("#coupon_code_id").val(response.code_id);
                            $("#coupon_code_amount").val(response.coupon_code_price);
                            $("#coupon_min_amount").val(response.minimum_amount || 0);
                            $("#tax-amount").text(parseFloat(response.tax_amount || 0).toFixed(2) + " {{Helper::Settings('currency_symbol')}}");
                        }
                    }
                });
            });
        }


      function recalculateTotalWithoutReward() {
        let grandTotal = document.getElementById('base_total');
        let currentTotal = parseFloat(grandTotal.value);

        var isGiftChecked = $("#userGift").is(":checked"); 
        if(isGiftChecked)
        {
            currentTotal=currentTotal+20;
        }

        // Delivery Charge
        let deliveryAmount=document.getElementById('inp-delivery-fee').value;
        if(deliveryAmount>0)
        {
            currentTotal=currentTotal+parseInt(deliveryAmount);
        }

        // Add back reward discount since it's removed now
        let rewardDiscount = parseFloat($("#reward_discount_applied").val()) || 0;
        let newTotal = currentTotal + rewardDiscount;

        $("#grand-total-amount").text(newTotal.toFixed(2) + " {{Helper::Settings('currency_symbol')}}");
        $("#inp-grand-total-amount").val(newTotal.toFixed(2));
    }

    $("#reward-close").on("click", function () {
        const currencySymbol = `{{ Helper::Settings('currency_symbol') }}`;
        const section = document.getElementById("rewardSection");
        const header = document.querySelector(".collapsible-header");

        $('#reward-success-box').hide();
        $("#amountDisplay").hide();
        $("#points").val('');
        $("#reward-button").show();
        $(".calculation-container").show();
        $("#clear-reward").hide();
        $("#reward_applied").val("");
        $("#reward_discount_applied").val("");

        $("#conversion_rate").val("");
        $("#reward_id").val("");
        $("#reward_points").val("");
        $("#li-reward").hide();

        section.style.display = "none";
        header.innerHTML = "▶ Apply Reward Points";

        let couponCode = $("#coupon_code").val();
        if (couponCode) {
            applyCouponAgain(couponCode);
        } else {
            recalculateTotalWithoutReward();
        }
    });

</script>

<script>
    function applyRewardAgain(rewardPoints) {
        let user_address_id = $('input[name="address_radio"]:checked').val();
        let is_buy_now = $('#buy-now').val();
        let pvariant_Ids = $("input[name='pvariant_Ids[]']").val();
        let buy_quantity = $("input[name='buy_quantity[]']").val();
        let purchase_type = $("input[name='purchase_radio']:checked").val();

        let grandTotal = document.getElementById('base_total');
        let currentTotal = parseFloat(grandTotal.value);

        // Delivery Fee remove from Total
        let deliveryFee=parseFloat(document.getElementById('inp-delivery-fee').value);

        // Gift
        var isGiftChecked = $("#userGift").is(":checked"); 

        $.ajax({
            type: "post",
            url: "{{ route('applyReward') }}",
            data: {
                reward_points: rewardPoints,
                user_address_id: user_address_id,
                is_buy_now: is_buy_now,
                pvariant_Ids: pvariant_Ids,
                buy_quantity: buy_quantity,
                purchase_type: purchase_type,
                currentTotal: currentTotal
            },
            success: function(response) {
                let deliveryFee = parseFloat(response.delivery_fee);
                let grandTotal = parseFloat(response.grand_total_amount);

                if(isGiftChecked)
                {
                    grandTotal+=20;
                }

                if (response.reward_id) {
                    if(deliveryFee>0)
                    {
                        $("#delivery_fee").text(deliveryFee.toFixed(2) + " {{Helper::Settings('currency_symbol')}}");
                        $("#delivery_charge").removeClass('delivery-display');
                        $("#delivery_fee").removeClass('delivery-display');
                    }
                    else
                    {
                        $("#delivery_fee").text("Yay! free delivery");
                    }
                    $("#inp-delivery-fee").val(deliveryFee.toFixed(2));

                    // update reward UI again, just like in your applyReward()
                    $("#reward_amount_text").text('-' + parseFloat(response.rewardAmount || 0).toFixed(2) + " {{Helper::Settings('currency_symbol')}}");
                     $("#grand-total-amount").text((grandTotal.toFixed(2)) + " {{Helper::Settings('currency_symbol')}}");
                    $("#inp-grand-total-amount").val((grandTotal.toFixed(2)));
                    $("#tax-amount").text(parseFloat(response.tax_amount || 0).toFixed(2) + " {{Helper::Settings('currency_symbol')}}");

                    $("#reward_applied").val("1");
                    $("#reward_points_applied").val(rewardPoints);

                    $("#reward-success-box").show();
                    $("#reward-success-text").text(parseInt(rewardPoints) + " Reward Points Redeemed");
                }
            }
        });
    }


    // Closing the coupon
    function recalculateTotalWithoutCoupon() {
        let grandTotal = document.getElementById('base_total');
        let currentTotal = parseFloat(grandTotal.value);

        var isGiftChecked = $("#userGift").is(":checked"); 
        if(isGiftChecked)
        {
            currentTotal=currentTotal+20;
        }

        // Delivery Charge
        let deliveryAmount=document.getElementById('inp-delivery-fee').value;
        if(deliveryAmount>0)
        {
            currentTotal=currentTotal+parseInt(deliveryAmount);
        }

        // Add back coupon discount since it’s removed now
        let couponDiscount = parseFloat($("#coupon_code_amount").val()) || 0;
        let newTotal = currentTotal + couponDiscount;

        $("#grand-total-amount").text(newTotal.toFixed(2) + " {{Helper::Settings('currency_symbol')}}");
        $("#inp-grand-total-amount").val(newTotal.toFixed(2));
    }


    $('#coupon-close').on('click', function() {
        $('#clear-coupon').hide(); 
        $('#coupon-success-box').hide();
        $('.loyalty-points-form-group').show();
        
        $('#li-coupon').hide();
        $("#coupon_code_id").val("");
        $("#coupon_percentage").val("");
        $("#coupon_code_amount").val("");
        $("#coupon_min_amount").val("");

        $("#coupon_applied").val("");
        $("#coupon_code").val('');
        $("#coupon").val('');

        let rewardPoints = $("#reward_points").val();
        if (rewardPoints && parseFloat(rewardPoints) > 0) {
            applyRewardAgain(rewardPoints);
        } else {
            recalculateTotalWithoutCoupon();
        }

    });

    // Guest Existing User Check & Inline Login Modal handlers
    var lastCheckedGuestEmail = '';
    var lastCheckedGuestPhone = '';

    $('#guest_phone').on("input", function() {
        this.value = this.value.replace(/[^0-9]/g, '');
    });

    function openInlineLoginModal(identifier, message) {
        $('#inlineLoginEmail').val(identifier);
        if (message) {
            $('#existingAccountMessage').text(message);
        }
        $('#inlineLoginPassword').val('');
        $('#inlineLoginError').hide().text('');
        var modalEl = document.getElementById('existingAccountModal');
        if (typeof bootstrap !== 'undefined' && bootstrap.Modal) {
            var modal = bootstrap.Modal.getOrCreateInstance(modalEl);
            modal.show();
        } else if (typeof $(modalEl).modal === 'function') {
            $(modalEl).modal('show');
        } else {
            $(modalEl).addClass('show').css('display', 'block');
            $('body').addClass('modal-open');
            if ($('#inlineModalBackdrop').length === 0) {
                $('body').append('<div class="modal-backdrop fade show" id="inlineModalBackdrop"></div>');
            }
        }
        setTimeout(function() {
            $('#inlineLoginPassword').focus();
        }, 350);
    }

    function closeInlineLoginModal() {
        var modalEl = document.getElementById('existingAccountModal');
        if (typeof bootstrap !== 'undefined' && bootstrap.Modal) {
            var modal = bootstrap.Modal.getInstance(modalEl);
            if (modal) modal.hide();
        } else if (typeof $(modalEl).modal === 'function') {
            $(modalEl).modal('hide');
        }
        $(modalEl).removeClass('show').css('display', 'none');
        $('body').removeClass('modal-open');
        $('#inlineModalBackdrop').remove();
        $('.modal-backdrop').remove();
    }

    function checkCustomerAccount(payload, callback) {
        var email = (payload.email || '').trim().toLowerCase();
        var phone = (payload.phone || '').trim();

        if (!email && !phone) {
            if (callback) callback(false);
            return;
        }

        $.ajax({
            url: "{{ route('checkout.check-existing-user') }}",
            type: "POST",
            data: JSON.stringify({ email: email, phone: phone }),
            contentType: "application/json",
            headers: { 'X-CSRF-TOKEN': "{{ csrf_token() }}" },
            dataType: 'json',
            success: function(res) {
                if (email) lastCheckedGuestEmail = email;
                if (phone) lastCheckedGuestPhone = phone;

                if (res && res.exists) {
                    var identifier = res.email || email || res.phone || phone;
                    $('#email-exists-alert').removeClass('d-none');
                    $('#inline-login-btn').attr('data-identifier', identifier);
                    openInlineLoginModal(identifier, res.message);
                    if (callback) callback(true);
                } else {
                    $('#email-exists-alert').addClass('d-none');
                    if (callback) callback(false);
                }
            },
            error: function() {
                if (callback) callback(false);
            }
        });
    }

    // Check account on guest email blur with format validation
    $(document).on('blur', '#guest_email', function() {
        var emailVal = $(this).val().trim();
        var emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
        if (!emailVal) {
            $('#guest_email_error').text(validation_email_required);
            return;
        }
        if (!emailRegex.test(emailVal)) {
            $('#guest_email_error').text(validation_email);
            return;
        }
        $('#guest_email_error').text('');
        checkCustomerAccount({ email: emailVal });
    });

    $(document).on('input', '#guest_email', function() {
        var emailVal = $(this).val().trim();
        var emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
        if (emailVal && emailRegex.test(emailVal)) {
            $('#guest_email_error').text('');
        }
    });

    // Check account on guest phone blur with length validation
    $(document).on('blur', '#guest_phone', function() {
        var phoneVal = $(this).val().trim();
        if (!phoneVal) {
            $('#guest_phone_error').text(validation_phone_required);
            return;
        }
        if (phoneVal.length < 8) {
            $('#guest_phone_error').text(validation_phone_minlength);
            return;
        }
        $('#guest_phone_error').text('');
        checkCustomerAccount({ phone: phoneVal });
    });

    $(document).on('input', '#guest_phone', function() {
        var phoneVal = $(this).val().trim();
        if (phoneVal && phoneVal.length >= 8) {
            $('#guest_phone_error').text('');
        }
    });

    // Click handler for inline login alert button
    $(document).on('click', '#inline-login-btn', function() {
        var id = $(this).attr('data-identifier') || ($('#guest_email').val() || '').trim() || ($('#guest_phone').val() || '').trim();
        if (id) {
            openInlineLoginModal(id);
        }
    });

    // Enter key submit in inline login modal
    $(document).on('submit', '#inlineLoginForm', function(e) {
        e.preventDefault();
        $('#inlineLoginActionBtn').click();
    });

    // Inline login submit
    $(document).on('click', '#inlineLoginActionBtn', function() {
        var email = $('#inlineLoginEmail').val().trim();
        var password = $('#inlineLoginPassword').val();
        var btn = $(this);

        if (!password) {
            $('#inlineLoginError').text('Please enter your password.').show();
            return;
        }

        btn.prop('disabled', true).text('Signing in...');
        $('#inlineLoginError').hide().text('');

        $.ajax({
            url: "{{ route('checkout.inline-login') }}",
            type: "POST",
            data: JSON.stringify({ email: email, password: password }),
            contentType: "application/json",
            headers: { 'X-CSRF-TOKEN': "{{ csrf_token() }}" },
            dataType: 'json',
            success: function(res) {
                if (res && res.success) {
                    window.location.href = res.redirect || "{{ route('checkout') }}";
                } else {
                    btn.prop('disabled', false).text('Log In to Account');
                    $('#inlineLoginError').text(res.message || 'Invalid email or password.').show();
                }
            },
            error: function(xhr) {
                btn.prop('disabled', false).text('Log In to Account');
                var err = xhr.responseJSON;
                $('#inlineLoginError').text(err && err.message ? err.message : 'Invalid credentials. Please try again.').show();
            }
        });
    });

    $(document).on('click', '#closeExistingAccountModal, #useDifferentEmailModalBtn', function() {
        closeInlineLoginModal();
        $('#guest_email').val('').focus();
        lastCheckedGuestEmail = '';
        lastCheckedGuestPhone = '';
    });

</script>

@include('frontend.components.address-modal')
@include('frontend.auth.partials.inline_login_modal')
@endsection