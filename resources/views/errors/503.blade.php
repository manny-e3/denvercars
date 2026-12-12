@extends('errors.layout')

@section('code', '503')
@section('title', 'Back Shortly')
@section('message', 'We\'re making a few improvements and will be back online very soon. Thank you for your patience.')

@section('actions')
    <a href="javascript:location.reload()" class="btn btn-gold">Try Again</a>
@endsection
