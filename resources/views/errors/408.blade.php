@extends('errors.layout')

@section('code', '408')
@section('title', 'Request Timed Out')
@section('message', 'The request took too long. Please check your connection and try again.')

@section('actions')
    <a href="javascript:location.reload()" class="btn btn-gold">Try Again</a>
    <a href="{{ url('/') }}" class="btn btn-outline">Back to Home</a>
@endsection
