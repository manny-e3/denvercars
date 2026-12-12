@extends('errors.layout')

@section('code', '500')
@section('title', 'Something Went Wrong')
@section('message', 'We hit an unexpected problem on our side. Please try again in a moment — if it keeps happening, contact us and we\'ll help with your booking.')

@section('actions')
    <a href="javascript:location.reload()" class="btn btn-gold">Try Again</a>
    <a href="{{ url('/') }}" class="btn btn-outline">Back to Home</a>
@endsection
