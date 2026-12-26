@extends('layout/app')

@section('content')
    <x-navbar></x-navbar>

    @include('About/about')

    @include('Components/footer/footer')
@endsection