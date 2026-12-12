@extends('errors.layout')

@section('code', '419')
@section('title', 'Page Expired')
@section('message', 'Your session timed out for security reasons. Go back, refresh the page and submit the form again — your details may need to be re-entered.')

@section('actions')
    <a href="javascript:history.back()" class="btn btn-gold">Go Back &amp; Retry</a>
    <a href="{{ url('/') }}" class="btn btn-outline">Back to Home</a>
@endsection
