@extends('layouts.app')
@section('title', 'Latest Jobs - MIIT Cyber Cafe')
@section('content')
<section class="py-20 bg-gray-50">
    <div class="max-w-6xl mx-auto px-6">
        <h1 class="text-4xl font-bold text-center mb-10">Latest Sarkari Jobs</h1>

        @if($jobs->count() > 0)
            <div class="space-y-6">
                @foreach($jobs as $job)
                <div class="bg-white p-6 rounded-lg shadow-md border-l-4 border-blue-600">
                    <h2 class="text-2xl font-bold text-blue-700">{{ $job->title }}</h2>
                    <p class="text-gray-600 mt-1"><b>Department:</b> {{ $job->department }}</p>
                    <p class="text-gray-600"><b>Last Date:</b> {{ $job->last_date }}</p>
                    <a href="{{ $job->apply_link }}" target="_blank" class="inline-block mt-3 bg-blue-600 text-white px-5 py-2 rounded hover:bg-blue-700">
                        Apply Online
                    </a>
                </div>
                @endforeach
            </div>
        @else
            <p class="text-center text-gray-500">Abhi koi nayi job nahi hai.</p>
        @endif
    </div>
</section>
@endsection

{{-- @extends('layouts.app')

@section('title', 'Sarkari Jobs - Prem Cyber Cafe & CSC Centre')

@section('content')
<section class="py-20 bg-gray-50">
    <div class="max-w-5xl mx-auto px-6">
        <h1 class="text-4xl font-bold text-center mb-10">Latest Sarkari Jobs</h1>

        <div class="bg-white p-6 rounded-lg shadow mb-4">
            <h2 class="text-xl font-bold text-blue-700">SSC CGL 2026</h2>
            <p>Last Date: 30/04/2026 | Post: 15000+</p>
            <a href="#" class="text-blue-500 hover:underline">Apply Online</a>
        </div>

        <div class="bg-white p-6 rounded-lg shadow mb-4">
            <h2 class="text-xl font-bold text-blue-700">Bihar Police Constable</h2>
            <p>Last Date: 15/05/2026 | Post: 20000</p>
            <a href="#" class="text-blue-500 hover:underline">Apply Online</a>
        </div>

    </div>
</section>
@endsection --}}
