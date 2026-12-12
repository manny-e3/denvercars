@extends('errors.layout')

@section('code', '400')
@section('title', 'Bad Request')
@section('message', 'Something about that request didn\'t look right. Please go back and try again.')

@section('actions')
    <a href="{{ url('/') }}" class="btn btn-gold">Back to Home</a>
    <a href="javascript:history.back()" class="btn btn-outline">Go Back</a>
@endsection
