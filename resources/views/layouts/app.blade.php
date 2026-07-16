<!DOCTYPE html>
<html lang="hi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'MIIT Cyber Cafe')</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-white flex flex-col min-h-screen">

    {{-- HEADER --}}
    <header class="bg-blue-700 text-white shadow-md sticky top-0 z-50">
        <div class="max-w-7xl mx-auto px-6 py-4 flex justify-between items-center">

            {{-- LOGO --}}
            <a href="/" class="text-2xl font-bold">Prem Cyber Cafe & CSC Centre</a>

            {{-- MENU --}}
            <nav class="hidden md:flex space-x-6 font-medium">
                <a href="/" class="hover:text-yellow-300 transition">Home</a>
                <a href="/about" class="hover:text-yellow-300 transition">About</a>
                <a href="/services" class="hover:text-yellow-300 transition">Services</a>
                <a href="/jobs" class="hover:text-yellow-300 transition">Sarkari Jobs</a>
                <a href="/result" class="hover:text-yellow-300 transition">Results</a>
                <a href="/blog" class="hover:text-yellow-300 transition">Blog</a>
                <a href="/gallery" class="hover:text-yellow-300 transition">Gallery</a>
                <a href="/career" class="hover:text-yellow-300 transition">Career</a>
                <a href="/contact" class="hover:text-yellow-300 transition">Contact</a>
            </nav>
        </div>
    </header>

    {{-- MAIN CONTENT --}}
    <main class="flex-grow">
        @yield('content')
    </main>

    {{-- FOOTER --}}
    <footer class="bg-gray-800 text-white py-8 mt-16">
        <div class="max-w-7xl mx-auto px-6 text-center">
            <p>© 2026 Prem Enterprises. All Rights Reserved.</p>
        </div>
    </footer>

</body>
</html>
