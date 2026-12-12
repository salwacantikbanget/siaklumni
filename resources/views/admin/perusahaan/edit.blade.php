<x-app-layout>
    <div class="max-w-2xl mx-auto p-6">
        <h1 class="text-2xl font-bold mb-4">Ubah Perusahaan</h1>

        <form method="POST" action="{{ route('admin.perusahaan.update', $item) }}">
            @csrf
            @method('PUT')
            @include('admin.perusahaan._form')
        </form>
    </div>
</x-app-layout>