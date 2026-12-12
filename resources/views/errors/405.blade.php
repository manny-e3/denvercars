@extends('errors.layout')

@section('code', '405')
@section('title', 'Action Not Allowed')
@section('message', 'That action isn\'t available on this page. Please go back and try again.')

@section('actions')
    <a href="{{ url('/') }}" class="btn btn-gold">Back to Home</a>
    <a href="javascript:history.back()" class="btn btn-outline">Go Back</a>
@endsection
