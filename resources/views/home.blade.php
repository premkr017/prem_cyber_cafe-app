@extends('layouts.app')

@section('title', 'Home - Prem Cyber Cafe & CSC Centre')

@section('content')
    {{-- Ek simple welcome section jisse error nahi aayega --}}
    <div style="padding: 100px 20px; text-align: center; background: #f8f9fa;">
        <h1 style="font-size: 2.5rem; color: #333;">Welcome to Prem Cyber Cafe & CSC Centre</h1>
        <p style="font-size: 1.2rem; color: #666; margin-top: 15px;">We provide all digital and online services.</p>
    </div>

    {{-- Purane saare sections ko niche temporary band (comment) kar diya hai --}}
    {{--
    @include('sections.hero')
    @include('sections.about')
    @include('sections.why-choose-us')
    @include('sections.services')
    @include('sections.education')
    @include('sections.recruitment')
    @include('sections.contact')
    @include('sections.form-request')
    --}}
@endsection
