<ul class="flex space-x-8 text-base font-semibold bg-white shadow-lg px-8 py-4 rounded-xl items-center justify-center">
    <li>
        <a href="{{ route('home') }}"
           class="transition-colors duration-200 px-4 py-2 rounded-lg
           {{ request()->routeIs('home') ? 'text-blue-600 bg-blue-50 shadow font-bold' : 'text-gray-500 hover:text-blue-500 hover:bg-blue-100' }}">
           <span class="flex items-center gap-2">
               <svg class="w-5 h-5 text-blue-500" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0h6"></path></svg>
               Home
           </span>
        </a>
    </li>
    <li>
        <a href="{{ route('posts.index') }}"
           class="transition-colors duration-200 px-4 py-2 rounded-lg
           {{ request()->routeIs('posts.*') ? 'text-green-600 bg-green-50 shadow font-bold' : 'text-gray-500 hover:text-green-500 hover:bg-green-100' }}">
           <span class="flex items-center gap-2">
               <svg class="w-5 h-5 text-green-500" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M19 21H5a2 2 0 01-2-2V7a2 2 0 012-2h4l2-2h6a2 2 0 012 2v12a2 2 0 01-2 2z"></path></svg>
               Blog
           </span>
        </a>
    </li>
    <li>
        <a href="{{ route('about') }}"
           class="transition-colors duration-200 px-4 py-2 rounded-lg
           {{ request()->routeIs('about') ? 'text-purple-600 bg-purple-50 shadow font-bold' : 'text-gray-500 hover:text-purple-500 hover:bg-purple-100' }}">
           <span class="flex items-center gap-2">
               <svg class="w-5 h-5 text-purple-500" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><circle cx="12" cy="7" r="4"></circle><path d="M5.5 21a9.5 9.5 0 0113 0"></path></svg>
               Nosotros
           </span>
        </a>
    </li>
    <li>
        <a href="{{ route('contacto') }}"
           class="transition-colors duration-200 px-4 py-2 rounded-lg
           {{ request()->routeIs('contacto') ? 'text-red-600 bg-red-50 shadow font-bold' : 'text-gray-500 hover:text-red-500 hover:bg-red-100' }}">
           <span class="flex items-center gap-2">
               <svg class="w-5 h-5 text-red-500" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M21 10a9 9 0 01-9 9 9 9 0 01-9-9h0A9 9 0 0112 1a9 9 0 019 9z"></path><path d="M12 7v4"></path><path d="M12 17h.01"></path></svg>
               Contacto
           </span>
        </a>
    </li>

    @auth
        <li>
            <form method="POST" action="{{ route('logout') }}" style="display: inline;">
                @csrf
                <button type="submit"
                        class="transition-colors duration-200 px-4 py-2 rounded-lg text-gray-500 hover:text-red-500 hover:bg-red-100">
                    <span class="flex items-center gap-2">
                        <svg class="w-5 h-5 text-red-500" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path d="M9 21H5a2 2 0 01-2-2V5a2 2 0 012-2h4"></path>
                            <polyline points="16,17 21,12 16,7"></polyline>
                            <line x1="21" y1="12" x2="9" y2="12"></line>
                        </svg>
                        Cerrar Sesión
                    </span>
                </button>
            </form>
        </li>
    @else
        <li>
            <a href="{{ route('login') }}"
               class="transition-colors duration-200 px-4 py-2 rounded-lg text-gray-500 hover:text-green-500 hover:bg-green-100">
                <span class="flex items-center gap-2">
                    <svg class="w-5 h-5 text-green-500" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path d="M15 3h4a2 2 0 012 2v14a2 2 0 01-2 2h-4"></path>
                        <polyline points="10,17 15,12 10,7"></polyline>
                        <line x1="15" y1="12" x2="3" y2="12"></line>
                    </svg>
                    Iniciar Sesión
                </span>
            </a>
        </li>
    @endauth
</ul>
