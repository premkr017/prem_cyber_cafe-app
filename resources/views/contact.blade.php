@extends('layouts.app')

@section('title', 'Contact Us - Prem Cyber Cafe & CSC Centre')

@section('content')
<section class="py-20 bg-gray-50">
    <div class="max-w-4xl mx-auto px-6">
        <h1 class="text-4xl font-bold text-center mb-10">Contact Us</h1>

        <div class="bg-white p-8 rounded-lg shadow-lg">
            <h2 class="text-2xl font-bold mb-4">Prem Cyber Cafe & CSC Centre</h2>
            <p class="mb-2"><b>Address:</b> East Champaran, Bihar, India</p>
            <p class="mb-2"><b>Phone:</b> +91 7323078109</p>
            <p class="mb-4"><b>Email:</b> nikeshkumar0147@gmail.com.com</p>

            <h3 class="text-xl font-bold mt-6 mb-3">Message Bheje</h3>
            <form>
                <input type="text" placeholder="Aapka Naam" class="w-full border p-3 rounded mb-3">
                <input type="email" placeholder="Email" class="w-full border p-3 rounded mb-3">
                <textarea placeholder="Message" rows="4" class="w-full border p-3 rounded mb-3"></textarea>
                <button class="bg-blue-700 text-white px-6 py-3 rounded hover:bg-blue-800">Send</button>
            </form>
        </div>
    </div>
</section>
@endsection
