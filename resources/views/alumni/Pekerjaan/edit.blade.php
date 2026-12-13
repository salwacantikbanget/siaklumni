<x-app-layout>
    <div class="max-w-2xl mx-auto p-6">
        <h1 class="text-2xl font-bold mb-4">Ubah Pekerjaan</h1>

        <form method="POST" action="{{ route('alumni.pekerjaan.update', $item) }}">
            @csrf
            @method('PUT')
            @include('alumni.pekerjaan._form')
        </form>
    </div>
</x-app-layout>