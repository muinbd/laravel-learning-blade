@extends('home.layout')

@section('title', 'Contact - TechWave Podcast')

@section('content')
    <section class="bg-[#140726] px-6 py-24">
      <div class="text-center mb-16">
        <h2 class="text-2xl min-[577px]:text-3xl font-bold text-white">
          Meet The Host
        </h2>
      </div>

      <div
        class="max-w-6xl mx-auto bg-[#2A0F4A] rounded-4xl p-8 flex flex-col min-[993px]:flex-row items-center gap-8"
      >
        <div class="shrink-0">
          
        </div>

        <div class="text-center min-[993px]:text-left">
          <h3 class="text-xl font-bold text-white mb-2">John Doe</h3>
          <p class="text-gray-400 text-sm mb-6 tracking-wide">
            Tech entrepreneur, productivity expert, and lifelong learner. Alex
            has been in the tech industry for over 10 years, working with
            startups and Fortune 500 companies. Through TechWave, Alex shares
            insights from industry leaders and practical advice for anyone
            looking to grow in tech.
          </p>
          <div
            class="flex items-center gap-4 justify-center min-[993px]:justify-start"
          >
            <a
              href="#"
              class="opacity-75 hover:opacity-100 transition border border-white/60 rounded-full justify-center w-9 h-9 flex items-center"
              ></a>
            <a
              href="#"
              class="opacity-75 hover:opacity-100 transition border border-white/60 rounded-full justify-center w-9 h-9 flex items-center"
              ></a>
            <a
              href="#"
              class="opacity-75 hover:opacity-100 transition border border-white/60 rounded-full justify-center w-9 h-9 flex items-center"
              ></a>
            <a
              href="#"
              class="opacity-75 hover:opacity-100 transition border border-white/60 rounded-full justify-center w-9 h-9 flex items-center"
              ></a>
          </div>
        </div>
      </div>
    </section>
@endsection