@extends('errors.layout')

@section('code', '413')
@section('title', 'Upload Too Large')
@section('message', 'The file or form you sent is too large. Please try a smaller one.')

@section('actions')
    <a href="javascript:history.back()" class="btn btn-gold">Go Back</a>
    <a href="{{ url('/') }}" class="btn btn-outline">Back to Home</a>
@endsection
