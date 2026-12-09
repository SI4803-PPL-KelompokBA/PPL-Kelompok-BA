@csrf

<div class="space-y-6 p-6 sm:p-8">

    <div>
        <label for="nama" class="mb-2 block text-sm font-semibold text-gray-700">
            Nama Periode <span class="text-red-500">*</span>
        </label>
        <input type="text" id="nama" name="nama"
            value="{{ old('nama', $period->nama) }}"
            placeholder="Contoh: Tahun 2027"
            required maxlength="100"
            class="w-full rounded-xl border border-gray-200 px-4 py-3 text-sm text-gray-700 shadow-sm focus:border-emerald-500 focus:ring-emerald-500">
        @error('nama')
            <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
        @enderror
    </div>

    <div class="grid grid-cols-1 gap-6 sm:grid-cols-2">
        <div>
            <label for="tanggal_mulai" class="mb-2 block text-sm font-semibold text-gray-700">
                Tanggal Mulai <span class="text-red-500">*</span>
            </label>
            <input type="date" id="tanggal_mulai" name="tanggal_mulai"
                value="{{ old('tanggal_mulai', $period->tanggal_mulai?->format('Y-m-d')) }}"
                required
                class="w-full rounded-xl border border-gray-200 px-4 py-3 text-sm text-gray-700 shadow-sm focus:border-emerald-500 focus:ring-emerald-500">
            @error('tanggal_mulai')
                <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label for="tanggal_selesai" class="mb-2 block text-sm font-semibold text-gray-700">
                Tanggal Selesai <span class="text-red-500">*</span>
            </label>
            <input type="date" id="tanggal_selesai" name="tanggal_selesai"
                value="{{ old('tanggal_selesai', $period->tanggal_selesai?->format('Y-m-d')) }}"
                required
                class="w-full rounded-xl border border-gray-200 px-4 py-3 text-sm text-gray-700 shadow-sm focus:border-emerald-500 focus:ring-emerald-500">
            @error('tanggal_selesai')
                <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
            @enderror
        </div>
    </div>

    <div>
        <label for="status" class="mb-2 block text-sm font-semibold text-gray-700">
            Status Periode <span class="text-red-500">*</span>
        </label>
        <select id="status" name="status" required
            class="w-full rounded-xl border border-gray-200 px-4 py-3 text-sm text-gray-700 shadow-sm focus:border-emerald-500 focus:ring-emerald-500">
            <option value="terbuka" {{ old('status', $period->status ?? 'terbuka') === 'terbuka' ? 'selected' : '' }}>
                Terbuka
            </option>
            <option value="ditutup" {{ old('status', $period->status) === 'ditutup' ? 'selected' : '' }}>
                Ditutup
            </option>
        </select>
        @error('status')
            <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
        @enderror
    </div>

    <div class="flex flex-col-reverse gap-3 border-t border-gray-100 pt-6 sm:flex-row sm:justify-end">
        <a href="{{ route('esg.periods.index') }}"
            class="inline-flex items-center justify-center rounded-xl border border-gray-200 px-5 py-3 text-sm font-semibold text-gray-600 transition hover:bg-gray-50">
            Batal
        </a>

        <button type="submit"
            class="inline-flex items-center justify-center rounded-xl bg-emerald-600 px-6 py-3 text-sm font-semibold text-white shadow-lg shadow-emerald-600/20 transition hover:bg-emerald-700">
            Simpan Periode
        </button>
    </div>
</div>
