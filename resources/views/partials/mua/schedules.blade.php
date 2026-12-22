<section class="border border-[#221a16]/15 bg-white p-6 sm:p-8">
    <div class="mb-6 flex items-baseline gap-3 border-b border-[#221a16]/15 pb-4">
        <span class="font-display text-sm text-[#8c3d26]" aria-hidden="true">01</span>
        <div>
            <h2 class="font-display text-2xl font-normal tracking-[-0.02em]">Jadwal &amp; jam operasional</h2>
            <p class="mt-1 text-sm leading-relaxed text-[#221a16]/60">Tentukan hari aktif dan jam kerja agar pesanan klien tidak bertabrakan atau masuk di luar jam buka.</p>
        </div>
    </div>

    <form action="{{ route('mua.schedules.update') }}" method="POST" class="space-y-5">
        @csrf
        @method('PUT')

        <div class="divide-y divide-[#221a16]/10 overflow-hidden border border-[#221a16]/15">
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
                    <div class="flex items-center gap-3 sm:w-44">
                        <input type="checkbox"
                               name="schedules[{{ $dayIndex }}][is_active]"
                               value="1"
                               id="active-{{ $dayIndex }}"
                               class="schedule-toggle size-4 cursor-pointer rounded-none border-[#221a16]/30 accent-[#221a16] focus:ring-2 focus:ring-[#221a16]/30"
                               data-target="{{ $dayIndex }}"
                               @checked($isActive)>
                        <label for="active-{{ $dayIndex }}" class="cursor-pointer select-none text-sm font-medium">
                            {{ $dayName }}
                        </label>
                    </div>

                    <!-- Jam operasional -->
                    <div class="flex items-center gap-3 transition-opacity sm:justify-end" id="time-inputs-{{ $dayIndex }}">
                        <label class="flex items-center gap-2">
                            <span class="text-[11px] uppercase tracking-[0.1em] text-[#221a16]/45">Buka</span>
                            <input type="time"
                                   name="schedules[{{ $dayIndex }}][start_time]"
                                   value="{{ $startTime }}"
                                   class="border border-[#221a16]/15 bg-white px-2.5 py-1.5 text-sm text-[#221a16] transition-colors focus:border-[#221a16] focus:outline-none focus:ring-0"
                                   required>
                        </label>

                        <span class="text-[#221a16]/30" aria-hidden="true">&ndash;</span>

                        <label class="flex items-center gap-2">
                            <span class="text-[11px] uppercase tracking-[0.1em] text-[#221a16]/45">Tutup</span>
                            <input type="time"
                                   name="schedules[{{ $dayIndex }}][end_time]"
                                   value="{{ $endTime }}"
                                   class="border border-[#221a16]/15 bg-white px-2.5 py-1.5 text-sm text-[#221a16] transition-colors focus:border-[#221a16] focus:outline-none focus:ring-0"
                                   required>
                        </label>
                    </div>
                </div>
            @endforeach
        </div>

        <div class="flex justify-end border-t border-[#221a16]/10 pt-5">
            <button type="submit" class="inline-flex items-center justify-center bg-[#221a16] px-5 py-3 text-sm font-medium text-[#f3ede2] transition-colors hover:bg-[#8c3d26] focus:outline-none focus-visible:ring-2 focus-visible:ring-[#8c3d26]/50 focus-visible:ring-offset-2 focus-visible:ring-offset-[#f3ede2]">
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
