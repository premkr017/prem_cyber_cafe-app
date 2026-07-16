@extends('layouts.app')

@section('title', 'About Us - MIIT Cyber Cafe & CSC Centre')

@section('content')

{{-- 2. ABOUT US SECTION --}}
<section class="py-16 md:py-20 bg-white">
    <div class="max-w-7xl mx-auto px-6">

        {{-- Section Heading --}}
        <div class="text-center mb-12">
            <h2 class="text-3xl md:text-4xl font-bold text-gray-800 mb-4">About Us</h2>
            <div class="w-24 h-1 bg-blue-600 mx-auto rounded"></div> {{-- Neeche blue line --}}
        </div>

        <div class="grid md:grid-cols-2 gap-10 md:gap-12 items-center">

            {{-- Left Side: Text Content --}}
            <div>
                <h3 class="text-2xl md:text-3xl font-bold text-blue-700 mb-4">
                    Prem Cyber Cafe & CSC Centre का परिचय
                </h3>
                <p class="text-gray-600 mb-4 leading-relaxed">
                    हमारा Cyber Cafe East Champaran में <span class="font-semibold text-blue-600">2019</span> से कार्यरत है।
                    हम CSC के अधिकृत सेवा केंद्र हैं और यहाँ सभी सरकारी व डिजिटल सेवाएं एक ही छत के नीचे उपलब्ध कराई जाती हैं।
                </p>
                <p class="text-gray-600 mb-6 leading-relaxed">
                    हमारा उद्देश्य है हर ग्राहक को <span class="font-semibold text-blue-600">Fast, Secure और Affordable</span> सेवा देना।
                </p>

                {{-- Features List --}}
                <h4 class="text-xl font-bold text-gray-800 mb-4">हमारी विशेषताएँ</h4>
                <ul class="space-y-3">
                    <li class="flex items-start">
                        <span class="text-green-500 text-xl mr-3 mt-1">✓</span>
                        <span class="text-gray-700 font-medium">Experienced Staff - अनुभवी और प्रशिक्षित कर्मचारी</span>
                    </li>
                    <li class="flex items-start">
                        <span class="text-green-500 text-xl mr-3 mt-1">✓</span>
                        <span class="text-gray-700 font-medium">Fast Service - 10 मिनट में काम निपटारा</span>
                    </li>
                    <li class="flex items-start">
                        <span class="text-green-500 text-xl mr-3 mt-1">✓</span>
                        <span class="text-gray-700 font-medium">Secure Data Handling - आपके डेटा की 100% सुरक्षा</span>
                    </li>
                    <li class="flex items-start">
                        <span class="text-green-500 text-xl mr-3 mt-1">✓</span>
                        <span class="text-gray-700 font-medium">Customer Satisfaction - ग्राहक संतुष्टि हमारी पहली प्राथमिकता</span>
                    </li>
                </ul>
            </div>

            {{-- Right Side: Image --}}
            <div>
                <img src="https://images.unsplash.com/photo-1556761175-5973dc0f32e7?w=800&auto=format&fit=crop"
                     alt="Prem Cyber Cafe & CSC Centre"
                     class="rounded-xl shadow-2xl w-full object-cover">
                <p class="text-center text-sm text-gray-500 mt-3 font-medium">CSC Authorized Centre</p>
            </div>

        </div>
    </div>
</section>

@endsection
