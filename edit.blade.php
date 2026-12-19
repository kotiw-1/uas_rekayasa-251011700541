<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">Edit Dokter</h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-2xl mx-auto sm:px-6 lg:px-8">
            @include('partials.alert')

            <form action="{{ route('admin.dokter.update', $dokter) }}" method="POST" class="bg-white shadow rounded-xl p-6 space-y-4">
                @csrf
                @method('PUT')
                @include('admin.dokter._form', ['dokter' => $dokter])
            </form>
        </div>
    </div>
</x-app-layout>