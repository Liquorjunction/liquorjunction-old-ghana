@extends('dashboard.layouts.auth')
@section('title', '403 - Access Denied')
@section('content')
<style>
    .error-403-wrapper {
        min-height: 100vh;
        display: flex;
        align-items: center;
        justify-content: center;
        padding: 24px 16px;
        background: #f8f9fb;
        box-sizing: border-box;
    }

    .error-403-card {
        width: 100%;
        max-width: 520px;
        background: #ffffff;
        border-radius: 16px;
        padding: 40px 28px;
        text-align: center;
        box-shadow: 0 10px 30px rgba(0, 0, 0, 0.08);
        border: 1px solid #eef0f4;
        box-sizing: border-box;
    }

    .error-403-image {
        margin-bottom: 20px;
    }

    .error-403-image img {
        max-width: 200px;
        width: 100%;
        height: auto;
        display: inline-block;
    }

    .error-403-code {
        font-size: 64px;
        font-weight: 800;
        line-height: 1;
        margin: 0 0 12px;
        color: #1f2937;
        letter-spacing: -1px;
    }

    .error-403-title {
        font-size: 22px;
        font-weight: 600;
        margin: 0 0 10px;
        color: #374151;
    }

    .error-403-desc {
        font-size: 15px;
        line-height: 1.6;
        color: #6b7280;
        margin: 0 0 28px;
    }

    .error-403-btn {
        display: inline-block;
        padding: 12px 28px;
        border-radius: 8px;
        font-size: 15px;
        font-weight: 600;
        text-decoration: none;
        background-color: #111827;
        color: #ffffff !important;
        transition: background-color 0.2s ease, transform 0.15s ease;
    }

    .error-403-btn:hover {
        background-color: #374151;
        transform: translateY(-1px);
    }

    @media (max-width: 576px) {
        .error-403-card {
            padding: 28px 20px;
            border-radius: 12px;
        }

        .error-403-image img {
            max-width: 150px;
        }

        .error-403-code {
            font-size: 48px;
        }

        .error-403-title {
            font-size: 18px;
        }

        .error-403-desc {
            font-size: 14px;
            margin-bottom: 22px;
        }

        .error-403-btn {
            width: 100%;
            box-sizing: border-box;
        }
    }
</style>

<div class="error-403-wrapper">
    <div class="error-403-card">
        <div class="error-403-image">
            <img src="{{ asset('assets/dashboard/images/error.png') }}" alt="403 Access Denied">
        </div>
        <h1 class="error-403-code">403</h1>
        <h2 class="error-403-title">Access Denied</h2>
        <p class="error-403-desc">
            Sorry, you are not authorized to access this page.
        </p>
        <a href="{{ route('frontend.home') }}" class="error-403-btn common-btn hvr-radial-out">Go Home</a>
    </div>
</div>
@endsection
