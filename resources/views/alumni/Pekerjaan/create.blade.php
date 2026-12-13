<x-app-layout>
    <div class="max-w-2xl mx-auto p-6">
        <h1 class="text-2xl font-bold mb-4">Tambah Pekerjaan</h1>

        <form method="POST" action="{{ route('alumni.pekerjaan.store') }}">
            @csrf
            @include('alumni.pekerjaan._form', ['item' => null])
        </form>
    </div>
</x-app-layout>