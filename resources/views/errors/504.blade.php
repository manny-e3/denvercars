@extends('errors.layout')

@section('code', '504')
@section('title', 'Gateway Timeout')
@section('message', 'Our system took too long to respond. Please try again in a moment.')

@section('actions')
    <a href="javascript:location.reload()" class="btn btn-gold">Try Again</a>
    <a href="{{ url('/') }}" class="btn btn-outline">Back to Home</a>
@endsection
