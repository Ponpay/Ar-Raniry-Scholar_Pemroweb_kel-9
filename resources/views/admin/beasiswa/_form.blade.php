@php $b = $beasiswa ?? null; @endphp
<div class="grid grid-cols-1 md:grid-cols-2 gap-4">
    <x-input name="nama" label="Nama Beasiswa" required placeholder="cth. Beasiswa Prestasi Akademik UIN" :value="$b?->nama" class="md:col-span-2" />
    <x-input name="penyelenggara" label="Penyelenggara" required placeholder="cth. UIN Ar-Raniry / BAZNAS" :value="$b?->penyelenggara" />

    <div class="{{ $class ?? '' }}">
        <label for="jenis" class="block text-[14px] font-semibold text-ink-soft mb-1.5">Jenis</label>
        <select id="jenis" name="jenis" required
                class="w-full rounded-kontrol border border-slate-300 bg-white px-3.5 py-2.5 text-[15px] shadow-sm focus:ring-2 focus:ring-indigo-500/40 focus:border-indigo-500 focus:outline-none">
            <option value="internal" @selected(old('jenis', $b?->jenis ?? 'internal') === 'internal')>Internal (UIN)</option>
            <option value="eksternal" @selected(old('jenis', $b?->jenis) === 'eksternal')>Eksternal</option>
        </select>
    </div>

    <div class="md:col-span-2 {{ $class ?? '' }}">
        <label for="deskripsi" class="block text-[14px] font-semibold text-ink-soft mb-1.5">Deskripsi</label>
        <textarea id="deskripsi" name="deskripsi" rows="4" required
                  placeholder="Jelaskan beasiswa: cakupan, syarat, tahap seleksi..."
                  class="w-full rounded-kontrol border border-slate-300 bg-white px-3.5 py-2.5 text-[15px] shadow-sm focus:ring-2 focus:ring-indigo-500/40 focus:border-indigo-500 focus:outline-none">{{ old('deskripsi', $b?->deskripsi) }}</textarea>
        @error('deskripsi') <p class="mt-1.5 text-[13px] text-red-600">{{ $message }}</p> @enderror
    </div>

    <x-input name="semester_min" label="Semester Minimal (opsional)" type="number" min="1" max="14" :value="$b?->semester_min" />
    <x-input name="semester_max" label="Semester Maksimal (opsional)" type="number" min="1" max="14" :value="$b?->semester_max" />
    <x-input name="ipk_min" label="IPK Minimal (opsional, 0-4)" type="number" step="0.01" min="0" max="4" :value="$b?->ipk_min" />
    <x-input name="kuota" label="Kuota (opsional)" type="number" min="0" :value="$b?->kuota" />

    <div class="md:col-span-2 {{ $class ?? '' }}">
        <label for="prodi" class="block text-[14px] font-semibold text-ink-soft mb-1.5">Prodi Relevan</label>
        <p class="text-[12.5px] text-ink-mute mb-2">Kosongkan jika terbuka untuk semua prodi. Tahan Ctrl/Cmd untuk memilih lebih dari satu.</p>
        <select id="prodi" name="prodi[]" multiple size="6"
                class="w-full rounded-kontrol border border-slate-300 bg-white px-3.5 py-2.5 text-[15px] shadow-sm focus:ring-2 focus:ring-indigo-500/40 focus:border-indigo-500 focus:outline-none">
            @foreach ($prodiList as $p)
                <option value="{{ $p }}" @selected(is_array(old('prodi', $b?->daftarProdi())) && in_array($p, old('prodi', $b?->daftarProdi())))>{{ $p }}</option>
            @endforeach
        </select>
    </div>

    <x-input name="tenggat" label="Tenggat Pendaftaran" type="date" required :value="old('tenggat', $b?->tenggat?->format('Y-m-d'))" />

    <div class="{{ $class ?? '' }}">
        <label for="status" class="block text-[14px] font-semibold text-ink-soft mb-1.5">Status</label>
        <select id="status" name="status" required
                class="w-full rounded-kontrol border border-slate-300 bg-white px-3.5 py-2.5 text-[15px] shadow-sm focus:ring-2 focus:ring-indigo-500/40 focus:border-indigo-500 focus:outline-none">
            <option value="draft" @selected(old('status', $b?->status ?? 'draft') === 'draft')>Draf</option>
            <option value="terbit" @selected(old('status', $b?->status) === 'terbit')>Terbit</option>
        </select>
    </div>

    <x-input name="sumber_url" label="Tautan Sumber (opsional)" type="url" placeholder="https://..." :value="$b?->sumber_url" class="md:col-span-2" />
</div>
