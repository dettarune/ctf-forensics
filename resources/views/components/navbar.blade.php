<nav class="bg-gray-800">
    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
        <div class="flex h-16 items-center justify-between">
            {{-- Logo --}}
            <div class="flex items-center">
                <img src="https://tailwindcss.com/plus-assets/img/logos/mark.svg?color=indigo&shade=500"
                     class="h-8 w-8" alt="Logo">

                {{-- Menu Desktop --}}
                <div class="hidden md:block ml-10">
                    <div class="flex space-x-4">
                        <x-admin.nav-link href="/home" :active="request()->is('home')">Home</x-admin.nav-link>
                        <x-admin.nav-link href="/profil" :active="request()->is('profil')">Profil</x-admin.nav-link>
                        <x-admin.nav-link href="/kontak" :active="request()->is('kontak')">Kontak</x-admin.nav-link>
                        <x-admin.nav-link href="/students" :active="request()->is('students')">Students</x-admin.nav-link>
                        <x-admin.nav-link href="/classrooms" :active="request()->is('classrooms')">Classrooms</x-admin.nav-link>
                        <x-admin.nav-link href="/teachers" :active="request()->is('teachers')">Teachers</x-admin.nav-link>
                        <x-admin.nav-link href="/menusubjects" :active="request()->is('menusubjects')">
                            Mata Pelajaran
                        </x-admin.nav-link>
                    </div>
                </div>
            </div>

            {{-- Auth Desktop (KANAN) --}}
            <div class="hidden md:flex items-center space-x-4">
                @guest
                    <a href="{{ route('login') }}" class="text-gray-300 hover:text-white">
                        Login
                    </a>
                @endguest

                @auth
                    <div class="relative">
                        <el-dropdown class="relative">
                            {{-- Trigger --}}
                            <button class="flex items-center focus:outline-none">
                                <img class="h-8 w-8 rounded-full object-cover"
                                     src="{{ Auth::user()->avatar
                                            ? asset('storage/' . Auth::user()->avatar)
                                            : 'https://ui-avatars.com/api/?name=' . urlencode(Auth::user()->email) }}"
                                     alt="Avatar">
                            </button>

                            {{-- Dropdown --}}
                            <el-menu anchor="bottom end"
                                     class="w-48 rounded-md bg-white shadow-md py-1">
                                <div class="px-4 py-2 text-sm text-gray-700 font-semibold">
                                    {{ Auth::user()->email }}
                                </div>
                                <hr>

                                <a href="#"
                                   class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100">
                                    Profile
                                </a>
                                <a href="#"
                                   class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100">
                                    Settings
                                </a>

                                <form method="POST" action="{{ route('logout') }}">
                                    @csrf
                                    <button type="submit"
                                            class="w-full text-left px-4 py-2 text-sm text-red-500 hover:bg-gray-100">
                                        Logout
                                    </button>
                                </form>
                            </el-menu>
                        </el-dropdown>
                    </div>
                @endauth
            </div>

            {{-- Mobile Button --}}
            <div class="md:hidden">
                <button command="--toggle" commandfor="mobile-menu"
                        class="p-2 text-gray-400 hover:text-white">
                    ☰
                </button>
            </div>
        </div>
    </div>

    {{-- Mobile Menu --}}
    <el-disclosure id="mobile-menu" hidden class="md:hidden px-2 pb-3 space-y-1">
        <x-admin.nav-link-mobile href="/home">Home</x-admin.nav-link-mobile>
        <x-admin.nav-link-mobile href="/profil">Profil</x-admin.nav-link-mobile>
        <x-admin.nav-link-mobile href="/kontak">Kontak</x-admin.nav-link-mobile>

        @guest
            <x-admin.nav-link-mobile href="{{ route('login') }}">
                Login
            </x-admin.nav-link-mobile>
        @endguest

        @auth
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit"
                        class="w-full text-left px-3 py-2 text-gray-300 hover:bg-gray-700 rounded-md">
                    Logout
                </button>
            </form>
        @endauth
    </el-disclosure>
</nav>
