@extends('layouts.app')

@section('title', 'Home - Prem Cyber Cafe & CSC Centre')

@section('content')

{{-- SIMPLE WELCOME SECTION --}}
<section class="py-20 bg-gradient-to-r from-blue-700 to-blue-900 text-white text-center">
    <div class="max-w-4xl mx-auto px-6">
        <h1 class="text-4xl md:text-5xl font-bold mb-4">
            Prem Cyber Cafe & CSC Centre me Swagat hai
        </h1>
        <p class="text-xl text-blue-100 mb-8">
            Patna ka Vishwasniya CSC Seva Kendra. Sabhi Sarkari kaam yaha hote hain.
        </p>
        <a href="/services" class="bg-white text-blue-700 px-8 py-4 rounded-lg font-bold text-lg hover:bg-gray-100">
            Hamari Services Dekhe
        </a>
    </div>
</section>

{{-- SIMPLE ABOUT SECTION --}}
<section class="py-16 bg-white">
    <div class="max-w-6xl mx-auto px-6 text-center">
        <h2 class="text-3xl font-bold mb-4">About Us</h2>
        <p class="text-gray-600">
            Hum 2019 se Patna me CSC ki sabhi services de rahe hain. Fast, Secure aur Affordable seva hamari pehchan hai.
        </p>
    </div>
</section>

@endsection
