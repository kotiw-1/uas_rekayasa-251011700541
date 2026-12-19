<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">Detail Dokter</h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white shadow rounded-xl p-6">
                <h3 class="text-2xl font-bold">{{ $dokter->nama }}</h3>
                <p class="text-gray-600">{{ $dokter->poli->nama }} &middot; {{ $dokter->spesialisasi }}</p>
                <p class="mt-2 text-sm text-gray-500">Kuota harian: {{ $dokter->kuota_harian }} pasien</p>

                <h4 class="mt-6 font-semibold">Jadwal Praktik</h4>
                <ul class="mt-2 list-disc list-inside text-gray-700">
                    @forelse ($dokter->jadwal as $j)
                        <li>{{ $j->hari }}, {{ substr($j->jam_mulai, 0, 5) }} - {{ substr($j->jam_selesai, 0, 5) }}</li>
                    @empty
                        <li class="list-none text-gray-500">Belum ada jadwal.</li>
                    @endforelse
                </ul>

                <a href="{{ route('admin.dokter.index') }}" class="inline-block mt-6 text-indigo-600 hover:underline">&larr; Kembali</a>
            </div>
        </div>
    </div>
</x-app-layout>