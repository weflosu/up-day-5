@extends('welcome')
@section('title', 'Главная')
@section('content')
    <div class="row">
        <div class="col"></div>
        <div class="col-8">
            <h2>Это главная страница</h2>
            <img src="{{ asset('assets/img/place.jpg') }}" alt="Главный зал" >
        </div>
        <div class="col"></div>
    </div>
@endsection()
