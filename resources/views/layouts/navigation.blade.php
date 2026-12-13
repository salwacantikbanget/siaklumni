@php
    $role = auth()->user()->role;

    // daftar menu: [nama tampil, alamat, pola route untuk penanda menu aktif]
    $menu = match ($role) {
        'admin' => [
            ['Dashboard', route('admin.dashboard'), 'admin.dashboard'],
            ['Alumni', route('admin.alumni.index'), 'admin.alumni.*'],
            ['Perusahaan', route('admin.perusahaan.index'), 'admin.perusahaan.*'],
                        ['Pekerjaan', route('admin.pekerjaan.index'), 'admin.pekerjaan.*'],
            ['Donasi', route('admin.donasi.index'), 'admin.donasi.*'],
            ['Kuesioner', route('admin.kuesioner.index'), 'admin.kuesioner.*'],
            ['Informasi Prodi', route('admin.informasi-prodi.index'), 'admin.informasi-prodi.*'],
            ['Akun', route('admin.akun.index'), 'admin.akun.*'],
            ['Rekap', route('kaprodi.dashboard'), 'kaprodi.dashboard'],
            ['Hasil Kuesioner', route('kaprodi.hasil-kuesioner'), 'kaprodi.hasil-kuesioner'],

        ],
        'kaprodi' => [
            ['Dashboard', route('kaprodi.dashboard'), 'kaprodi.dashboard'],
            ['Hasil Kuesioner', route('kaprodi.hasil-kuesioner'), 'kaprodi.hasil-kuesioner'],
        ],
        default => [
            ['Dashboard', route('alumni.dashboard'), 'alumni.dashboard'],
            ['Pekerjaan', route('alumni.pekerjaan.index'), 'alumni.pekerjaan.*'],
            ['Donasi', route('alumni.donasi.index'), 'alumni.donasi.*'],
        ],
    };

    $labelPeran = ['admin' => 'Admin', 'kaprodi' => 'Kaprodi', 'alumni' => 'Alumni'][$role] ?? $role;
@endphp

<nav x-data="{ open: false }" class="bg-white border-b border-gray-100">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between h-16">
            <div class="flex">
                <div class="shrink-0 flex items-center">
                    <a href="{{ route('dashboard') }}" class="text-xl font-bold text-indigo-600">SIAKLUMNI</a>
                </div>

                <div class="hidden space-x-8 sm:-my-px sm:ms-10 sm:flex">
                    @foreach ($menu as [$label, $url, $pola])
                        <x-nav-link :href="$url" :active="request()->routeIs($pola)">
                            {{ $label }}
                        </x-nav-link>
                    @endforeach
                </div>
            </div>

            <div class="hidden sm:flex sm:items-center sm:ms-6">
                <span class="me-3 px-2 py-1 text-xs bg-indigo-100 text-indigo-700 rounded">{{ $labelPeran }}</span>

                <x-dropdown align="right" width="48">
                    <x-slot name="trigger">
                        <button class="inline-flex items-center px-3 py-2 text-sm font-medium text-gray-500 bg-white rounded-md hover:text-gray-700 focus:outline-none transition">
                            <div>{{ Auth::user()->name }}</div>
                            <div class="ms-1">
                                <svg class="fill-current h-4 w-4" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z" clip-rule="evenodd" />
                                </svg>
                            </div>
                        </button>
                    </x-slot>

                    <x-slot name="content">
                        <x-dropdown-link :href="route('profile.edit')">Akun Saya</x-dropdown-link>

                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <x-dropdown-link :href="route('logout')"
                                    onclick="event.preventDefault(); this.closest('form').submit();">
                                Log Out
                            </x-dropdown-link>
                        </form>
                    </x-slot>
                </x-dropdown>
            </div>

            <div class="-me-2 flex items-center sm:hidden">
                <button @click="open = ! open" class="inline-flex items-center justify-center p-2 rounded-md text-gray-400 hover:text-gray-500 hover:bg-gray-100 focus:outline-none transition">
                    <svg class="h-6 w-6" stroke="currentColor" fill="none" viewBox="0 0 24 24">
                        <path :class="{'hidden': open, 'inline-flex': ! open }" class="inline-flex" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
                        <path :class="{'hidden': ! open, 'inline-flex': open }" class="hidden" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>
        </div>
    </div>

    <div :class="{'block': open, 'hidden': ! open}" class="hidden sm:hidden">
        <div class="pt-2 pb-3 space-y-1">
            @foreach ($menu as [$label, $url, $pola])
                <x-responsive-nav-link :href="$url" :active="request()->routeIs($pola)">
                    {{ $label }}
                </x-responsive-nav-link>
            @endforeach
        </div>

        <div class="pt-4 pb-1 border-t border-gray-200">
            <div class="px-4">
                <div class="font-medium text-base text-gray-800">{{ Auth::user()->name }}</div>
                <div class="font-medium text-sm text-gray-500">{{ Auth::user()->email }} ({{ $labelPeran }})</div>
            </div>

            <div class="mt-3 space-y-1">
                <x-responsive-nav-link :href="route('profile.edit')">Akun Saya</x-responsive-nav-link>

                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <x-responsive-nav-link :href="route('logout')"
                            onclick="event.preventDefault(); this.closest('form').submit();">
                        Log Out
                    </x-responsive-nav-link>
                </form>
            </div>
        </div>
    </div>
</nav>