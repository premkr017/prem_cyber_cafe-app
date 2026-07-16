{{-- HERO SECTION --}}
<section class="relative bg-gradient-to-r from-blue-700 to-blue-900 text-white">
    <div class="max-w-7xl mx-auto px-6 py-20 md:py-28">
        <div class="grid md:grid-cols-2 gap-10 items-center">

            {{-- Left Side: Text --}}
            <div>
                <h1 class="text-3xl md:text-5xl font-bold leading-tight mb-4">
                    MIIT Cyber Cafe & CSC Centre
                </h1>
                <p class="text-lg md:text-xl text-blue-100 mb-6">
                    Patna ka No.1 CSC Seva Kendra. Sabhi Sarkari kaam, Form, Result, Job ek hi jagah.
                </p>

                {{-- Buttons --}}
                <div class="flex flex-wrap gap-4">
                    <a href="/services" class="bg-white text-blue-700 px-6 py-3 rounded-lg font-bold hover:bg-gray-100 transition">
                        Hamari Services
                    </a>
                    <a href="/contact" class="border-2 border-white text-white px-6 py-3 rounded-lg font-bold hover:bg-white hover:text-blue-700 transition">
                        Contact Kare
                    </a>
                </div>

                {{-- Trust Points --}}
                <div class="mt-8 flex gap-6 text-sm">
                    <p>✓ CSC Authorized</p>
                    <p>✓ 2019 se Seva me</p>
                    <p>✓ Fast Service</p>
                </div>
            </div>

            {{-- Right Side: Image --}}
            <div class="hidden md:block">
                <img src="https://images.unsplash.com/photo-1521791136064-7986c2920216?w=700&auto=format&fit=crop"
                     alt="Cyber Cafe"
                     class="rounded-xl shadow-2xl">
            </div>

        </div>
    </div>

    {{-- Bottom Wave --}}
    <div class="absolute bottom-0 left-0 w-full overflow-hidden">
        <svg viewBox="0 0 500 150" preserveAspectRatio="none" class="w-full h-12 md:h-20">
            <path d="M0.00,49.98 C150.00,150.00 349.20,-50.00 500.00,49.98 L500.00,150.00 L0.00,150.00 Z"
                  style="stroke: none; fill: #ffffff;"></path>
        </svg>
    </div>
</section>
