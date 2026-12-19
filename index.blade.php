<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">Reservasi Saya</h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            @include('partials.alert')

            <div class="bg-white shadow rounded-xl p-6">
                <div class="flex justify-end mb-4">
                    <a href="{{ route('pasien.reservasi.create') }}"
                       class="px-4 py-2 bg-emerald-600 text-white rounded-lg text-sm hover:bg-emerald-700">+ Buat Reservasi</a>
                </div>

                <div class="overflow-x-auto">
                    <table class="min-w-full text-sm">
                        <thead class="bg-gray-100 text-gray-600 text-left">
                            <tr>
                                <th class="px-4 py-3">Tanggal</th>
                                <th class="px-4 py-3">Dokter</th>
                                <th class="px-4 py-3">Poli</th>
                                <th class="px-4 py-3">Jam</th>
                                <th class="px-4 py-3">Status</th>
                                <th class="px-4 py-3">Rujukan</th>
                                <th class="px-4 py-3 text-right">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y">
                            @forelse ($reservasi as $r)
                                <tr>
                                    <td class="px-4 py-3">{{ $r->tanggal_kunjungan->format('d M Y') }}</td>
                                    <td class="px-4 py-3 font-medium">{{ $r->jadwal->dokter->nama }}</td>
                                    <td class="px-4 py-3">{{ $r->jadwal->dokter->poli->nama }}</td>
                                    <td class="px-4 py-3">{{ substr($r->jadwal->jam_mulai, 0, 5) }}</td>
                                    <td class="px-4 py-3">
                                        @php
                                            $warna = [
                                                'menunggu' => 'bg-yellow-100 text-yellow-800',
                                                'dikonfirmasi' => 'bg-blue-100 text-blue-800',
                                                'selesai' => 'bg-green-100 text-green-800',
                                                'batal' => 'bg-red-100 text-red-800',
                                            ][$r->status];
                                        @endphp
                                        <span class="px-2 py-1 rounded-full text-xs {{ $warna }}">{{ ucfirst($r->status) }}</span>
                                    </td>
                                    <td class="px-4 py-3">
                                        @if ($r->surat_rujukan)
                                            <a href="{{ route('rujukan.download', $r) }}" class="text-blue-600 hover:underline">Unduh</a>
                                        @else
                                            <span class="text-gray-400">-</span>
                                        @endif
                                    </td>
                                    <td class="px-4 py-3 text-right">
                                        @if ($r->status === 'menunggu')
                                            <form action="{{ route('pasien.reservasi.destroy', $r) }}" method="POST"
                                                  onsubmit="return confirm('Batalkan reservasi ini?')">
                                                @csrf
                                                @method('DELETE')
                                                <button class="text-red-600 hover:underline">Batalkan</button>
                                            </form>
                                        @endif
                                    </td>
                                </tr>
                            @empty
                                <tr><td colspan="7" class="px-4 py-6 text-center text-gray-500">Belum ada reservasi.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                <div class="mt-4">{{ $reservasi->links() }}</div>
            </div>
        </div>
    </div>
</x-app-layout>