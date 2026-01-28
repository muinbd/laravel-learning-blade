   <nav
        class="max-w-7xl mx-auto flex items-center justify-between px-6 h-[92px]"
      >
        <div>
          <a href="/" id="site-title">TechWave</a>
        </div>

       <ul
          class="flex items-center gap-10 text-sm font-medium text-gray-200"
        >
        <li class="opacity-80 hover:opacity-100 hover:text-white transition {{ request()->routeIs('home') ? 'text-red-300 font-semibold': '' }}">
            <a href="/">Home</a>
          </li>
          <li class="opacity-80 hover:opacity-100 hover:text-white transition {{ request()->routeIs('about') ? 'text-red-300 font-semibold': '' }}">
            <a href="/about">About</a>
          </li>
          <li class="opacity-80 hover:opacity-100 hover:text-white transition {{ request()->routeIs('projects') ? 'text-red-300 font-semibold': '' }}">
            <a href="/projects">Projects</a>
          </li>
          <li class="opacity-80 hover:opacity-100 hover:text-white transition {{ request()->routeIs('contact') ? 'text-red-300 font-semibold': '' }}">
            <a href="/contact">Contact</a>
          </li>
          <li class="opacity-80 hover:opacity-100 hover:text-white transition">
            <a href="/contact">Support</a>
          </li>
          
        </ul>

      </nav>