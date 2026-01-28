@extends('home.layout')

@section('content')
<section
      class="relative min-h-[calc(100vh-92px)] flex items-center justify-center px-6"
    >
    <img
        src="images/hero-bg.png"
        alt="Hero Background"
        class="absolute inset-0 w-full h-full object-cover -z-10"
      />
      <div class="text-center">
        <h1
          class="text-3xl min-[577px]:text-4xl min-[993px]:text-5xl font-bold mb-4"
        >
          TechWave
        </h1>
        @if ($stack == 'Laravel')
        <p
          class="text-gray-300 text-sm min-[577x]:text-base mt-4 max-w-xl mx-auto"
        >Web Developer & Laravel Enthusiasts</p>
        @elseif ($stack == 'Django')
        <p
          class="text-gray-300 text-sm min-[577px]:text-base mt-4 max-w-xl mx-auto"
        >Web Developer & Django Enthusiasts</p>
        @else
        <p
          class="text-gray-300 text-sm min-[577px]:text-base mt-4 max-w-xl mx-auto"
        >Web Developer</p>
        @endif
        <p class="mt-4">Your daily dose of tech insights, productivity hacks, and personal
          growth
        </p>
        <div
          class="flex flex-col min-[577px]:flex-row items-center justify-center gap-4 mt-6"
        >
          <button id="btn-text"
            class="flex items-center gap-2 px-4 py-2 text-sm font-medium rounded-full bg-gradient-to-r from-pink-500 via-purple-500 to-yellow-400 transition-transform duration-300 hover:scale-105"
          >
            
            Listen on Spotify
          </button>
          @if($contactButton)
<button
            class="flex items-center gap-2 px-4 py-2 text-sm font-medium rounded-full border border-[#00FF88] text-[#00FF88] hover:bg-white hover:text-black transition duration-300"
          >
            
            Subscribe
          </button>
          @endif
        </div>
      </div>
      
    </section>
@endsection
        
    
       