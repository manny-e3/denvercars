@extends('layouts.admin-auth')

@section('title', 'Forgot Password')

@section('content')
<div class="auth-split-wrapper">
    <!-- Visual Side -->
    <div class="auth-split-visual">
        <div class="auth-split-content">
            <h1 class="brand-logo-text font-serif">DenverLimo Car Services LLC</h1>
            <p class="fs-18px italic font-serif mb-4">"Your journey, elevated."</p>
            <div style="width: 40px; height: 4px; background: #eab308;"></div>
        </div>
    </div>

    <!-- Form Side -->
    <div class="auth-split-form-side">
        <div class="auth-form-inner">
            <div class="nk-block-head">
                <div class="nk-block-head-content">
                    <h2 class="nk-block-title font-serif">Forgot Password</h2>
                    <p class="text-soft fs-15px">Enter the email address for your account and we'll send you a link to reset your password.</p>
                </div>
            </div>

            @include('auth.partials.status')
            <form id="auth-form" action="{{ route('password.email') }}" method="POST" class="mt-5">
                @csrf
                <div class="form-group mb-4">
                    <label class="form-label">Email Address</label>
                    <div class="form-control-wrap">
                        <div class="form-icon form-icon-right">
                            <em class="icon ni ni-mail"></em>
                        </div>
                        <input type="email" name="email" class="form-control form-control-lg" placeholder="Enter your email" value="{{ old('email') }}" required autofocus>
                    </div>
                    @error('email') <span class="text-danger mt-1 d-block fs-12px">{{ $message }}</span> @enderror
                </div>

                <div class="form-group pt-2">
                    <button type="submit" id="auth-submit-btn" class="btn btn-lg btn-primary btn-block">
                        <span id="btn-text">Send Reset Link</span>
                        <em id="btn-icon" class="icon ni ni-arrow-right"></em>
                    </button>
                </div>
            </form>

            <div class="text-center mt-4">
                <a href="{{ route('login') }}" class="link link-primary fw-bold d-inline-flex align-items-center gap-1" style="color: #8a6d3b !important;">
                    <em class="icon ni ni-arrow-left"></em>
                    <span>Back to Sign In</span>
                </a>
            </div>
        </div>
    </div>
</div>

@include('auth.partials.submit-spinner', ['loadingText' => 'Sending...'])
@endsection
