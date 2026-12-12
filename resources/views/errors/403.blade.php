@extends('errors.layout')

@section('code', '403')
@section('title', 'Access Denied')
@section('message', 'You don\'t have permission to view this page. If you think this is a mistake, please contact us.')

@section('actions')
    <a href="{{ url('/') }}" class="btn btn-gold">Back to Home</a>
    <a href="javascript:history.back()" class="btn btn-outline">Go Back</a>
@endsection
