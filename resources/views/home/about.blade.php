@extends('home.layout')

@section('title', 'About - TechWave Podcast')

@section('content')
    <section class="relative bg-[#1A0B2E] px-6 py-24">
      <div class="max-w-5xl mx-auto text-center">
        <div class="border-b border-[#412567] pb-12 mb-16">
          <h2 class="text-3xl min-[577px]:text-4xl font-bold text-white">
            About The Podcast
          </h2>
          <p
            class="text-gray-400 text-sm min-[577px]:text-base mt-5 max-w-3xl mx-auto"
          >
            TechWave is your go-to podcast for staying ahead in the fast-paced
            world of technology. We break down complex topics into digestible
            insights, explore productivity strategies that actually work, and
            share stories of personal growth from industry leaders.
            <br /><br />
            Join thousands of young professionals and tech enthusiasts who start
            their day with TechWave.
          </p>
        </div>

        <div id="skills" class="grid grid-cols-2 min-[993px]:grid-cols-2 gap-8 mt-16">
          

          <div>
            <h3 class="text-4xl tracking-widest font-extrabold text-[#00FF88]">
              Frontend Skill
            </h3>
            <ul class="mt-4">
              @forelse ($frontendTools as $tool)
                <li>{{$loop->iteration}} - {{ $tool }}</li>
              @empty
                <li>No frontend skills listed.</li>
              @endforelse
          </div>

          <div>
            <h3 class="text-4xl tracking-widest font-extrabold text-[#00FF88]">
              Backend Skill
            </h3>
            <ul class="mt-4">
              {{-- @foreach ($backendTools as $tool)
                <li>{{$loop->iteration}} - {{ $tool }}</li>
              @endforeach --}}

              @forelse ($backendTools as $tool)
                <li>{{$loop->iteration}} - {{ $tool }}</li>
              @empty
                <li>No backend skills listed.</li>
              @endforelse
            </ul>
          </div>
        </div>
      </div>
    </section>
@endsection
@push('styles')
    <style>
        #skills li {
            margin-bottom: 8px;
            color: #e0c2c2;
        }
    </style>
@endpush