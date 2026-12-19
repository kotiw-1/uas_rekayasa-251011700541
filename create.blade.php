<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">Buat Reservasi</h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-2xl mx-auto sm:px-6 lg:px-8">
            @include('partials.alert')

            <form action="{{ route('pasien.reservasi.store') }}" method="POST" enctype="multipart/form-data"
                  class="bg-white shadow rounded-xl p-6 space-y-4">
                @csrf

                <div>
                    <label class="block text-sm font-medium text-gray-700">Dokter dan Jadwal</label>
                    <select name="jadwal_dokter_id" class="mt-1 block w-full rounded-lg border-gray-300" required>
                        <option value="">-- Pilih jadwal --</option>
                        @foreach ($jadwal as $j)
                            <option value="{{ $j->id }}" @selected(old('jadwal_dokter_id') == $j->id)>
                                {{ $j->dokter->poli->nama }} - {{ $j->dokter->nama }} ({{ $j->hari }}, {{ substr($j->jam_mulai, 0, 5) }}-{{ substr($j->jam_selesai, 0, 5) }})
                            </option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700">Tanggal Kunjungan</label>
                    <input type="date" name="tanggal_kunjungan" min="{{ now()->toDateString() }}"
                           value="{{ old('tanggal_kunjungan') }}" class="mt-1 block w-full rounded-lg border-gray-300" required>
                    <p class="text-xs text-gray-500 mt-1">Tanggal harus sesuai hari praktik jadwal yang dipilih.</p>
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700">Keluhan</label>
                    <textarea name="keluhan" rows="3" class="mt-1 block w-full rounded-lg border-gray-300">{{ old('keluhan') }}</textarea>
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700">Surat Rujukan (PDF/JPG/PNG, maks. 2 MB)</label>
                    <input type="file" name="surat_rujukan" accept=".pdf,.jpg,.jpeg,.png" class="mt-1 block w-full text-sm">
                </div>

                <div class="flex gap-2">
                    <button class="px-4 py-2 bg-emerald-600 text-white rounded-lg hover:bg-emerald-700">Kirim Reservasi</button>
                    <a href="{{ route('pasien.reservasi.index') }}" class="px-4 py-2 bg-gray-200 rounded-lg">Batal</a>
                </div>
            </form>
        </div>
    </div>
</x-app-layout>