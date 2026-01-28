<!doctype html>
<html lang="en">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>@yield('title', 'Home - TechWave Podcast')</title>
    <link rel="preconnect" href="https://fonts.googleapis.com" />
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
    <link
      href="https://fonts.googleapis.com/css2?family=Inter:ital,opsz,wght@0,14..32,100..900;1,14..32,100..900&display=swap"
      rel="stylesheet"
    />
    {{-- <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script> --}}
    @vite('resources/css/app.css')
    @stack('styles')
  </head>
  <body class="bg-black text-white">
    <!-- Navbar Section -->
    <header class="w-full bg-[#1A0B2E] border-b border-[#412567]">
      
     @include('partials.nav')

    </header>
        
    @yield('content')

        <!-- Footer Section -->
  @include('partials.footer')
    @vite('resources/js/app.js')
    @stack('scripts')
  </body>
</html>