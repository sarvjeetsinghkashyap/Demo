@extends('layouts.layout1')

@section('title', 'Home: Tripzivo')

@section('header')
    <video id="hero-video" autoplay loop preload="auto" muted playsinline src="assets/hero.mp4"></video>
    <div class="heroOver">
        <h1>Tripzivo.com</h1><br>
        <p>Travelling with soul</p>
    </div>
@endsection

@section('main')
    <h3>Main Section</h3>
@endsection

@section('footer')
    <h3>Footer</h3>
@endsection

@push('scripts')
    
@endpush