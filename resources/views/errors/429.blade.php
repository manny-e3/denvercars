@extends('errors.layout')

@section('code', '429')
@section('title', 'Too Many Requests')
@section('message', 'You\'ve made too many requests in a short time. Please wait a minute, then try again.')

@section('actions')
    <a href="javascript:location.reload()" class="btn btn-gold">Try Again</a>
    <a href="{{ url('/') }}" class="btn btn-outline">Back to Home</a>
@endsection
