<div>
    <label class="block text-sm font-medium text-gray-700">Poli</label>
    <select name="poli_id" class="mt-1 block w-full rounded-lg border-gray-300" required>
        <option value="">-- Pilih poli --</option>
        @foreach ($poli as $p)
            <option value="{{ $p->id }}" @selected(old('poli_id', $dokter->poli_id ?? '') == $p->id)>{{ $p->nama }}</option>
        @endforeach
    </select>
</div>

<div>
    <label class="block text-sm font-medium text-gray-700">Nama Dokter</label>
    <input type="text" name="nama" value="{{ old('nama', $dokter->nama ?? '') }}"
           class="mt-1 block w-full rounded-lg border-gray-300" required>
</div>

<div>
    <label class="block text-sm font-medium text-gray-700">Spesialisasi</label>
    <input type="text" name="spesialisasi" value="{{ old('spesialisasi', $dokter->spesialisasi ?? '') }}"
           class="mt-1 block w-full rounded-lg border-gray-300" required>
</div>

<div>
    <label class="block text-sm font-medium text-gray-700">Kuota Pasien per Hari</label>
    <input type="number" name="kuota_harian" min="1" value="{{ old('kuota_harian', $dokter->kuota_harian ?? 20) }}"
           class="mt-1 block w-full rounded-lg border-gray-300" required>
</div>

<div class="flex gap-2">
    <button class="px-4 py-2 bg-indigo-600 text-white rounded-lg hover:bg-indigo-700">Simpan</button>
    <a href="{{ route('admin.dokter.index') }}" class="px-4 py-2 bg-gray-200 rounded-lg">Batal</a>
</div>