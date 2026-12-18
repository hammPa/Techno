<section class="panel p-6 sm:p-7">
    <div class="mb-5">
        <h2 class="font-display text-2xl font-normal tracking-tight">Jadwal &amp; jam operasional</h2>
        <p class="mt-1 text-sm leading-relaxed text-ink/60">Tentukan hari aktif dan jam kerja agar pesanan klien tidak bertabrakan atau masuk di luar jam buka.</p>
    </div>

    <form action="{{ route('mua.schedules.update') }}" method="POST" class="space-y-5">
        @csrf
        @method('PUT')

        <div class="divide-y divide-ink/10 overflow-hidden rounded-xl border border-ink/10">
            @foreach($days as $dayIndex => $dayName)
                @php
                    $schedule  = $schedules->get($dayIndex);
                    $isActive  = old("schedules.{$dayIndex}.is_active", $schedule ? $schedule->is_active : ($dayIndex !== 0));
                    $startTime = old("schedules.{$dayIndex}.start_time", $schedule ? \Carbon\Carbon::parse($schedule->start_time)->format('H:i') : '08:00');
                    $endTime   = old("schedules.{$dayIndex}.end_time", $schedule ? \Carbon\Carbon::parse($schedule->end_time)->format('H:i') : '17:00');
                @endphp

                <div class="flex flex-col justify-between gap-4 p-4 sm:flex-row sm:items-center sm:px-5" id="row-day-{{ $dayIndex }}">
                    <input type="hidden" name="schedules[{{ $dayIndex }}][day_of_week]" value="{{ $dayIndex }}">

                    <!-- Status hari aktif -->
                    <div class="flex items-center gap-3 sm:w-40">
                        <input type="checkbox"
                               name="schedules[{{ $dayIndex }}][is_active]"
                               value="1"
                               id="active-{{ $dayIndex }}"
                               class="schedule-toggle size-4 cursor-pointer rounded border-ink/30 accent-ink focus:ring-2 focus:ring-ink/30"
                               data-target="{{ $dayIndex }}"
                               @checked($isActive)>
                        <label for="active-{{ $dayIndex }}" class="cursor-pointer select-none text-sm font-medium">
                            {{ $dayName }}
                        </label>
                    </div>

                    <!-- Jam operasional -->
                    <div class="flex items-center gap-3 transition-opacity sm:justify-end" id="time-inputs-{{ $dayIndex }}">
                        <label class="flex items-center gap-2">
                            <span class="text-xs text-ink/50">Buka</span>
                            <input type="time"
                                   name="schedules[{{ $dayIndex }}][start_time]"
                                   value="{{ $startTime }}"
                                   class="rounded-lg border border-ink/15 bg-white px-2.5 py-1.5 text-sm text-ink transition-colors focus:border-ink/45 focus:outline-none focus:ring-4 focus:ring-ink/[0.05]"
                                   required>
                        </label>

                        <span class="text-ink/30" aria-hidden="true">&ndash;</span>

                        <label class="flex items-center gap-2">
                            <span class="text-xs text-ink/50">Tutup</span>
                            <input type="time"
                                   name="schedules[{{ $dayIndex }}][end_time]"
                                   value="{{ $endTime }}"
                                   class="rounded-lg border border-ink/15 bg-white px-2.5 py-1.5 text-sm text-ink transition-colors focus:border-ink/45 focus:outline-none focus:ring-4 focus:ring-ink/[0.05]"
                                   required>
                        </label>
                    </div>
                </div>
            @endforeach
        </div>

        <div class="flex justify-end">
            <button type="submit" class="btn-ink">
                Simpan jadwal
            </button>
        </div>
    </form>
</section>

<script>
    document.querySelectorAll('.schedule-toggle').forEach(toggle => {
        function updateRowState(el) {
            const container = document.getElementById(`time-inputs-${el.dataset.target}`);
            if (!container) return;
            container.classList.toggle('opacity-40', !el.checked);
            container.classList.toggle('pointer-events-none', !el.checked);
        }

        toggle.addEventListener('change', () => updateRowState(toggle));
        updateRowState(toggle);
    });
</script>
