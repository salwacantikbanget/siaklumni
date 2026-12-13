<x-app-layout>
    <div class="max-w-2xl mx-auto p-6">
        <h1 class="text-2xl font-bold mb-4">Ubah Catatan Donasi</h1>

        <form method="POST" action="{{ route('alumni.donasi.update', $item) }}" enctype="multipart/form-data">
            @csrf
            @method('PUT')
            @include('alumni.donasi._form')
        </form>
    </div>
</x-app-layout>