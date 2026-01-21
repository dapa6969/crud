<!-- Tambahkan di dalam menu navigasi setelah Dashboard -->
@auth
    <div class="hidden space-x-8 sm:-my-px sm:ms-10 sm:flex">
        <x-nav-link :href="route('internships.index')" :active="request()->routeIs('internships.*')">
            {{ __('Peserta Magang') }}
        </x-nav-link>
    </div>

    @if(auth()->user()->isAdmin())
    <div class="hidden space-x-8 sm:-my-px sm:ms-10 sm:flex">
        <x-nav-link :href="route('internships.create')" :active="request()->routeIs('internships.create')">
            {{ __('Tambah Peserta') }}
        </x-nav-link>
    </div>
    @endif
@endauth