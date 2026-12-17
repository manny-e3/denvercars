@extends('layouts.admin-auth')

@section('title', 'Reset Password')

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
                    <h2 class="nk-block-title font-serif">Reset Password</h2>
                    <p class="text-soft fs-15px">Choose a new password for your account.</p>
                </div>
            </div>

            @include('auth.partials.status')
            @error('email') <div class="alert alert-danger mt-3 fs-14px" role="alert">{{ $message }} <a href="{{ route('password.request') }}">Request a new link</a></div> @enderror
            <form id="auth-form" action="{{ route('password.update') }}" method="POST" class="mt-5">
                @csrf
                <input type="hidden" name="token" value="{{ $request->route('token') }}">
                <input type="hidden" name="email" value="{{ $request->email }}">

                <div class="form-group mb-4">
                    <label class="form-label">New Password</label>
                    <div class="form-control-wrap">
                        <a href="#" class="form-control-icon form-control-icon-right passcode-switch lg" data-target="password">
                            <em class="passcode-icon icon-show icon ni ni-eye"></em>
                            <em class="passcode-icon icon-hide icon ni ni-eye-off"></em>
                        </a>
                        <input type="password" name="password" id="password" class="form-control form-control-lg" placeholder="At least 8 characters" minlength="8" required autofocus>
                    </div>
                    @error('password') <span class="text-danger mt-1 d-block fs-12px">{{ $message }}</span> @enderror
                </div>

                <div class="form-group mb-4">
                    <label class="form-label">Confirm Password</label>
                    <div class="form-control-wrap">
                        <a href="#" class="form-control-icon form-control-icon-right passcode-switch lg" data-target="password_confirmation">
                            <em class="passcode-icon icon-show icon ni ni-eye"></em>
                            <em class="passcode-icon icon-hide icon ni ni-eye-off"></em>
                        </a>
                        <input type="password" name="password_confirmation" id="password_confirmation" class="form-control form-control-lg" placeholder="Re-enter new password" minlength="8" required>
                    </div>
                </div>

                <div class="form-group pt-2">
                    <button type="submit" id="auth-submit-btn" class="btn btn-lg btn-primary btn-block">
                        <span id="btn-text">Update Password</span>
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

@include('auth.partials.submit-spinner', ['loadingText' => 'Updating...'])
@endsection
