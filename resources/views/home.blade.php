@extends('layouts.app')

@section('title', 'Home - MIIT Cyber Cafe')

@section('content')
    @include('sections.hero')
    @include('sections.about')
    @include('sections.why-choose-us')
    @include('sections.services')

    {{-- @include('sections.education') --}}
    {{-- @include('sections.recruitment') --}}
    {{-- @include('sections.contact') --}}
    {{-- @include('sections.form-request') --}}

@endsection
