@extends('errors.layout')

@section('code', '401')
@section('title', 'Sign In Required')
@section('message', 'You need to sign in to view this page.')

@section('actions')
    <a href="{{ url('/login') }}" class="btn btn-gold">Sign In</a>
    <a href="{{ url('/') }}" class="btn btn-outline">Back to Home</a>
@endsection
