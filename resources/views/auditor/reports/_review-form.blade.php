
@if ($report->status_audit === 'menunggu_audit')
    <div class="mt-6 space-y-6">
        <div class="rounded-lg border p-4">
            <h3 class="text-lg font-semibold mb-3">
                Persetujuan Laporan
            </h3>

            <form method="POST"
                  action="{{ route('auditor.reports.approve', $report) }}"
                  class="space-y-3">
                @csrf

                <div>
                    <label for="catatan_persetujuan" class="block text-sm font-medium mb-1">
                        Catatan Auditor (opsional)
                    </label>

                    <textarea
                        id="catatan_persetujuan"
                        name="catatan_auditor"
                        rows="3"
                        class="w-full rounded-md border-gray-300 shadow-sm"
                        placeholder="Tambahkan catatan jika diperlukan..."
                    >{{ old('catatan_auditor') }}</textarea>
                </div>

                <button type="submit"
                        class="rounded-md bg-green-600 px-4 py-2 text-white hover:bg-green-700"
                        onclick="return confirm('Apakah Anda yakin ingin menyetujui laporan ini?')">
                    Setujui Laporan
                </button>
            </form>
        </div>

        <div class="rounded-lg border p-4">
            <h3 class="text-lg font-semibold mb-3">
                Permintaan Revisi
            </h3>

            <form method="POST"
                  action="{{ route('auditor.reports.revise', $report) }}"
                  class="space-y-3">
                @csrf

                <div>
                    <label for="catatan_revisi" class="block text-sm font-medium mb-1">
                        Catatan Revisi <span class="text-red-600">*</span>
                    </label>

                    <textarea
                        id="catatan_revisi"
                        name="catatan_auditor"
                        rows="3"
                        required
                        minlength="10"
                        maxlength="2000"
                        class="w-full rounded-md border-gray-300 shadow-sm"
                        placeholder="Jelaskan bagian laporan yang perlu diperbaiki..."
                    >{{ old('catatan_auditor') }}</textarea>
                </div>

                <button type="submit"
                        class="rounded-md bg-yellow-600 px-4 py-2 text-white hover:bg-yellow-700"
                        onclick="return confirm('Apakah Anda yakin ingin meminta revisi laporan ini?')">
                    Minta Revisi
                </button>
            </form>
        </div>
    </div>
@else
    <div class="mt-6 rounded-lg border p-4">
        <p class="font-medium">
            Laporan sudah diproses oleh Auditor.
        </p>

        <p class="mt-2 text-sm">
            Status:
            <strong>{{ str_replace('_', ' ', ucfirst($report->status_audit)) }}</strong>
        </p>

        @if ($report->catatan_auditor)
            <p class="mt-2 text-sm">
                Catatan Auditor: {{ $report->catatan_auditor }}
            </p>
        @endif
    </div>
@endif
