@extends ('home.layout')

@section('title', 'Projects - TechWave Podcast')

@section('content')
    <section class="bg-[#140726] px-6 py-24">
      <div class="text-center mb-16">
        <h2 class="text-2xl min-[577px]:text-3xl font-bold text-white">
          Why Choose TechWave
        </h2>
      </div>
      <div
        class="max-w-6xl mx-auto grid grid-cols-1 min-[993px]:grid-cols-3 gap-8"
      >
        <!-- Card 1 -->
        <div class="bg-[#2A0F4A] rounded-4xl p-8 min-[993px]:row-span-2">
          
          <h3 class="text-lg font-bold tracking-wide text-white mb-3">
            Premium Audio Quality
          </h3>
          <p class="text-gray-300 text-sm">
            Experience crystal-clear sound with professional-grade recording
            equipment and expert audio engineering. Every episode is mastered
            for optimal listening across all devices and platforms.
          </p>
        </div>

        <!-- Card 2 -->
        <div class="bg-[#2A0F4A] rounded-4xl p-8 min-[993px]:col-span-2">
          
          <h3 class="text-lg font-bold tracking-wide text-white mb-3">
            Mobile Friendly
          </h3>
          <p class="text-gray-300 text-sm">
            Listen on the go with seamless mobile experience and offline
            downloads available anytime, anywhere.
          </p>
        </div>

        <!-- Card 3 -->
        <div class="bg-[#2A0F4A] rounded-4xl p-8 min-[993px]:col-span-2">
          
          <h3 class="text-lg font-bold tracking-wide text-white mb-3">
            Global Community
          </h3>
          <p class="text-gray-300 text-sm">
            Connect with tech enthusiasts from over 120 countries worldwide.
          </p>
        </div>

        <!-- Card 4 -->
        <div class="bg-[#2A0F4A] rounded-4xl p-8 min-[993px]:col-span-2">
          
          <h3 class="text-lg font-bold tracking-wide text-white mb-3">
            Exclusive Interviews
          </h3>
          <p class="text-gray-300 text-sm">
            Get unprecedented access to industry titans, startup founders, and
            tech visionaries. Our host secures exclusive conversations you won’t
            find anywhere else, diving deep into their journeys, failures, and
            success strategies.
          </p>
        </div>

        <!-- Card 5 -->
        <div class="bg-[#2A0F4A] rounded-4xl p-8">
          
          <h3 class="text-lg font-bold tracking-wide text-white mb-3">
            Rich Resources
          </h3>
          <p class="text-gray-300 text-sm">
            Access show notes, transcripts, and additional learning materials
            for every episode.
          </p>
        </div>
      </div>
    </section>
@endsection