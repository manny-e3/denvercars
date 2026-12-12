@extends('errors.layout')

@section('code', '502')
@section('title', 'Bad Gateway')
@section('message', 'We\'re having trouble reaching part of our system. Please try again in a moment.')

@section('actions')
    <a href="javascript:location.reload()" class="btn btn-gold">Try Again</a>
    <a href="{{ url('/') }}" class="btn btn-outline">Back to Home</a>
@endsection
