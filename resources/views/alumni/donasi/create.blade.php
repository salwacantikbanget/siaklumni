<x-app-layout>
    <div class="max-w-2xl mx-auto p-6">
        <h1 class="text-2xl font-bold mb-4">Catat Donasi</h1>

        <form method="POST" action="{{ route('alumni.donasi.store') }}" enctype="multipart/form-data">
            @csrf
            @include('alumni.donasi._form', ['item' => null])
        </form>
    </div>
</x-app-layout>