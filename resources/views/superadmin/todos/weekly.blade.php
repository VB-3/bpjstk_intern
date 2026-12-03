<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between w-full gap-4">
            <h2 class="font-bold text-xl text-gray-800 leading-tight flex items-center gap-2">
                <svg class="w-6 h-6 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                </svg>
                Rangkuman Note To-Do List Mingguan
            </h2>
            <div class="text-xs font-semibold text-gray-500 bg-gray-100/80 px-3 py-1.5 rounded-xl border border-gray-200 hidden sm:block">
                Minggu ke-{{ $weekNumber }} ({{ $weekYear }}) • Senin – Jumat
            </div>
        </div>
    </x-slot>

    <div class="page-wrapper" x-data="{
        copied: false,
        showPlainNote: false,
        copyNote() {
            const el = this.$refs.plainNoteSource;
            const text = el.value;
            if (navigator.clipboard && navigator.clipboard.writeText) {
                navigator.clipboard.writeText(text).then(() => {
                    this.copied = true;
                    setTimeout(() => this.copied = false, 2500);
                });
            } else {
                el.classList.remove('hidden');
                el.select();
                document.execCommand('copy');
                el.classList.add('hidden');
                this.copied = true;
                setTimeout(() => this.copied = false, 2500);
            }
        }
    }">
        {{-- ── Mode Switcher & PDF Actions ──────────────────────────────── --}}
        <div class="flex flex-col md:flex-row md:items-center justify-between gap-3">
            <div class="inline-flex p-1 bg-white/80 backdrop-blur-md rounded-2xl border border-gray-200/80 shadow-sm w-fit">
                <a href="{{ route('superadmin.todos.index', array_filter(['user_id' => request('user_id')])) }}"
                   class="inline-flex items-center gap-2 px-4 py-2 rounded-xl text-xs font-bold text-gray-600 hover:text-green-700 hover:bg-green-50/80 transition-all">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 10h16M4 14h16M4 18h16"/>
                    </svg>
                    Daftar Harian
                </a>
                <a href="{{ route('superadmin.todos.weekly', array_filter(['week' => $weekValue, 'user_id' => request('user_id')])) }}"
                   class="inline-flex items-center gap-2 px-4 py-2 rounded-xl text-xs font-bold bg-green-600 text-white shadow-sm transition-all">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                    </svg>
                    Rangkuman Note Mingguan
                </a>
            </div>

            <div class="flex flex-wrap items-center gap-2">
                <button type="button" @click="showPlainNote = !showPlainNote"
                        class="inline-flex items-center gap-2 px-3.5 py-2.5 rounded-xl text-xs font-bold bg-white hover:bg-amber-50 text-gray-700 hover:text-amber-800 border border-gray-200 shadow-sm transition-all">
                    <svg class="w-4 h-4 text-amber-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                    </svg>
                    <span x-text="showPlainNote ? 'Tutup Teks Note' : 'Lihat Teks Note'">Lihat Teks Note</span>
                </button>

                <button type="button" @click="copyNote()"
                        class="inline-flex items-center gap-2 px-3.5 py-2.5 rounded-xl text-xs font-bold bg-white hover:bg-green-50 text-gray-700 hover:text-green-700 border border-gray-200 shadow-sm transition-all">
                    <svg class="w-4 h-4 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 5H6a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2v-1M8 5a2 2 0 002 2h2a2 2 0 002-2M8 5a2 2 0 012-2h2a2 2 0 012 2m0 0h2a2 2 0 012 2v3m2 4H10m0 0l3-3m-3 3l3 3"/>
                    </svg>
                    <span x-text="copied ? 'Tersalin!' : 'Salin Note'">Salin Note</span>
                </button>

                <a href="{{ route('superadmin.todos.weeklyPdf', array_filter(['week' => $weekValue, 'user_id' => request('user_id'), 'preview' => 1])) }}"
                   target="_blank" rel="noopener noreferrer"
                   class="inline-flex items-center gap-2 px-3.5 py-2.5 rounded-xl text-xs font-bold bg-white hover:bg-gray-50 text-gray-700 border border-gray-200 shadow-sm transition-all">
                    <svg class="w-4 h-4 text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                    </svg>
                    Preview PDF
                </a>

                <a href="{{ route('superadmin.todos.weeklyPdf', array_filter(['week' => $weekValue, 'user_id' => request('user_id')])) }}"
                   class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl text-xs font-bold text-white shadow-md shadow-red-200/70 hover:opacity-95 transition-all"
                   style="background: linear-gradient(135deg, #dc2626, #b91c1c);">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                    </svg>
                    Download PDF
                </a>
            </div>
        </div>

        {{-- ── Filter Card ──────────────────────────────────────────────── --}}
        <div class="glass-effect rounded-3xl p-6 shadow-md border border-white/60">
            <form method="GET" action="{{ route('superadmin.todos.weekly') }}" class="grid grid-cols-1 lg:grid-cols-12 gap-4 items-end">
                {{-- Week Picker + Prev/Next --}}
                <div class="lg:col-span-5">
                    <label for="week" class="block text-xs font-bold text-gray-600 uppercase tracking-wider mb-2">Pilih Minggu (Senin – Jumat)</label>
                    <div class="flex items-center gap-2">
                        <a href="{{ route('superadmin.todos.weekly', array_filter(['week' => $prevWeek, 'user_id' => request('user_id')])) }}"
                           class="p-2.5 rounded-xl bg-gray-50 hover:bg-green-50 text-gray-600 hover:text-green-700 border border-gray-200 transition-colors"
                           title="Minggu Sebelumnya">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/>
                            </svg>
                        </a>

                        <input type="week" id="week" name="week" value="{{ $weekValue }}" onchange="this.form.submit()"
                               class="flex-1 px-3.5 py-2.5 border border-gray-200 bg-gray-50 focus:bg-white focus:border-green-500 focus:ring-2 focus:ring-green-200 rounded-xl text-sm font-semibold transition-all outline-none">

                        <a href="{{ route('superadmin.todos.weekly', array_filter(['week' => $nextWeek, 'user_id' => request('user_id')])) }}"
                           class="p-2.5 rounded-xl bg-gray-50 hover:bg-green-50 text-gray-600 hover:text-green-700 border border-gray-200 transition-colors"
                           title="Minggu Berikutnya">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                            </svg>
                        </a>

                        @if($weekValue !== $currentWeek)
                            <a href="{{ route('superadmin.todos.weekly', array_filter(['week' => $currentWeek, 'user_id' => request('user_id')])) }}"
                               class="px-3 py-2.5 rounded-xl text-xs font-bold bg-green-50 hover:bg-green-100 text-green-700 border border-green-200 whitespace-nowrap transition-colors">
                                Minggu Ini
                            </a>
                        @endif
                    </div>
                </div>

                {{-- Peserta Filter --}}
                <div class="lg:col-span-4">
                    <label for="user_id" class="block text-xs font-bold text-gray-600 uppercase tracking-wider mb-2">Peserta Magang</label>
                    <div class="relative">
                        <div class="absolute inset-y-0 left-3 flex items-center pointer-events-none text-gray-400">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                            </svg>
                        </div>
                        <select id="user_id" name="user_id" onchange="this.form.submit()"
                                class="w-full pl-9 pr-4 py-2.5 border border-gray-200 bg-gray-50 focus:bg-white focus:border-green-500 focus:ring-2 focus:ring-green-200 rounded-xl text-sm font-medium transition-all outline-none">
                            <option value="">Semua Peserta</option>
                            @foreach($interns as $intern)
                                <option value="{{ $intern->id }}" {{ request('user_id') == $intern->id ? 'selected' : '' }}>
                                    {{ $intern->name }}@if($intern->nim) ({{ $intern->nim }})@endif
                                </option>
                            @endforeach
                        </select>
                    </div>
                </div>

                {{-- Action Buttons --}}
                <div class="lg:col-span-3 flex items-center gap-2">
                    <button type="submit"
                            class="flex-1 inline-flex items-center justify-center gap-2 px-4 py-2.5 rounded-xl font-bold text-sm text-white shadow-md shadow-green-200 hover:shadow-lg transition-all"
                            style="background: linear-gradient(135deg, #16a34a, #15803d);">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 4a1 1 0 011-1h16a1 1 0 011 1v2.586a1 1 0 01-.293.707l-6.414 6.414a1 1 0 00-.293.707V17l-4 4v-6.586a1 1 0 00-.293-.707L3.293 7.293A1 1 0 013 6.586V4z"/>
                        </svg>
                        Tampilkan
                    </button>
                    @if(request()->filled('user_id') || $weekValue !== $currentWeek)
                        <a href="{{ route('superadmin.todos.weekly') }}"
                           class="px-3.5 py-2.5 bg-gray-100 hover:bg-red-50 hover:text-red-600 text-gray-500 rounded-xl text-sm font-semibold border border-gray-200 transition-colors"
                           title="Reset Filter">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                            </svg>
                        </a>
                    @endif
                </div>
            </form>
        </div>

        {{-- ── Quick Summary Stats ──────────────────────────────────────── --}}
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
            <div class="glass-effect rounded-2xl p-4 border border-white/60">
                <p class="text-[11px] font-bold text-gray-400 uppercase tracking-wider">Periode Mingguan</p>
                <p class="text-sm font-extrabold text-gray-900 mt-1">{{ $periodLabel }}</p>
                <p class="text-xs text-green-700 font-semibold mt-0.5">Minggu ke-{{ $weekNumber }} • Senin – Jumat</p>
            </div>
            <div class="glass-effect rounded-2xl p-4 border border-white/60">
                <p class="text-[11px] font-bold text-gray-400 uppercase tracking-wider">Peserta Ditampilkan</p>
                <p class="text-2xl font-extrabold text-gray-900 mt-1">{{ $weeklyNotes->count() }} <span class="text-xs font-semibold text-gray-400">Orang</span></p>
            </div>
            <div class="glass-effect rounded-2xl p-4 border border-white/60">
                <p class="text-[11px] font-bold text-gray-400 uppercase tracking-wider">To-Do List Terisi</p>
                <p class="text-2xl font-extrabold text-green-700 mt-1">{{ $totalFilled }} <span class="text-xs font-semibold text-gray-400">/ {{ $totalSlots }} hari</span></p>
            </div>
            <div class="glass-effect rounded-2xl p-4 border border-white/60">
                <p class="text-[11px] font-bold text-gray-400 uppercase tracking-wider">Tidak Mengisi (Ditandai "-")</p>
                <p class="text-2xl font-extrabold text-amber-600 mt-1">{{ $totalMissing }} <span class="text-xs font-semibold text-gray-400">tanggal</span></p>
            </div>
        </div>

        {{-- ── Optional Plain Text Note Box ─────────────────────────────── --}}
        <div x-show="showPlainNote" x-cloak class="glass-effect rounded-3xl p-6 shadow-md border border-amber-200/80 bg-amber-50/40">
            <div class="flex items-center justify-between mb-3">
                <div>
                    <h3 class="text-sm font-extrabold text-gray-900">Format Teks Note (Siap Salin)</h3>
                    <p class="text-xs text-gray-500">Salin teks ini jika ingin ditempel ke catatan, laporan, atau WhatsApp.</p>
                </div>
                <button type="button" @click="copyNote()"
                        class="px-3 py-1.5 rounded-xl text-xs font-bold bg-amber-500 hover:bg-amber-600 text-white transition-colors">
                    <span x-text="copied ? 'Tersalin!' : 'Salin Semua'">Salin Semua</span>
                </button>
            </div>
            <textarea readonly rows="12"
                      class="w-full rounded-2xl border border-amber-200 bg-white/95 p-4 text-xs font-mono text-gray-700 leading-relaxed focus:outline-none">{{ $notePlainText }}</textarea>
        </div>

        {{-- Single source textarea for Copy Note --}}
        <textarea x-ref="plainNoteSource" class="hidden" readonly>{{ $notePlainText }}</textarea>

        {{-- ── Note Sheet Preview ───────────────────────────────────────── --}}
        <div class="bg-white rounded-3xl shadow-lg border border-gray-200/80 overflow-hidden">
            {{-- Paper Header --}}
            <div class="px-6 sm:px-8 py-6 border-b-4 border-green-600 bg-gradient-to-r from-green-900 via-green-800 to-emerald-800 text-white">
                <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                    <div>
                        <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-lg bg-white/15 text-[11px] font-bold uppercase tracking-wider text-green-100 mb-2">
                            Note Rangkuman Mingguan
                        </span>
                        <h3 class="text-xl font-extrabold tracking-tight">Rangkuman To-Do List Peserta Magang</h3>
                        <p class="text-sm text-green-100 mt-1">
                            Periode: <span class="font-bold text-white">{{ $periodLabel }}</span> (Senin – Jumat, Minggu ke-{{ $weekNumber }})
                        </p>
                    </div>
                    <div class="text-left sm:text-right text-xs text-green-100 space-y-1 bg-white/10 px-4 py-3 rounded-2xl border border-white/15">
                        <div>Peserta: <span class="font-bold text-white">{{ $selectedUser ? $selectedUser->name : 'Semua Peserta (' . $weeklyNotes->count() . ')' }}</span></div>
                        <div>Tanggal Kosong: <span class="font-bold text-white">Diisi tanda "-"</span></div>
                    </div>
                </div>
            </div>

            {{-- Paper Body --}}
            <div class="p-6 sm:p-8 space-y-8 bg-[#fcfdfb]">
                @forelse($weeklyNotes as $idx => $note)
                    <div class="rounded-2xl border border-gray-200 bg-white shadow-sm overflow-hidden">
                        {{-- Intern Note Header --}}
                        <div class="px-5 py-4 bg-gray-50/90 border-b border-gray-200 flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                            <div class="flex items-center gap-3">
                                <div class="w-10 h-10 rounded-xl bg-gradient-to-br from-green-600 to-emerald-700 text-white font-extrabold text-sm flex items-center justify-center shrink-0 shadow-sm">
                                    {{ strtoupper(substr($note['user']->name, 0, 1)) }}
                                </div>
                                <div>
                                    <div class="flex flex-wrap items-center gap-2">
                                        <span class="text-xs font-bold text-gray-400">#{{ $idx + 1 }}</span>
                                        <h4 class="text-base font-extrabold text-gray-900">{{ $note['user']->name }}</h4>
                                        @if(!empty($note['user']->nim))
                                            <span class="font-mono text-[11px] bg-white border border-gray-200 px-2 py-0.5 rounded-lg text-gray-600 font-semibold">
                                                {{ $note['user']->nim }}
                                            </span>
                                        @endif
                                    </div>
                                    <p class="text-xs text-gray-500">{{ $note['user']->email }}</p>
                                </div>
                            </div>

                            <div class="flex flex-wrap items-center gap-2">
                                <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-xl text-xs font-bold {{ $note['filled_count'] === 5 ? 'bg-green-100 text-green-800 border border-green-200' : 'bg-amber-50 text-amber-800 border border-amber-200' }}">
                                    {{ $note['filled_count'] }}/5 Hari Terisi
                                </span>
                                <span class="inline-flex items-center gap-1 px-3 py-1 rounded-xl text-xs font-bold bg-blue-50 text-blue-700 border border-blue-200">
                                    BPU: {{ $note['total_bpu'] }}
                                </span>
                            </div>
                        </div>

                        {{-- Monday - Friday Entries --}}
                        <div class="overflow-x-auto">
                            <table class="w-full text-left text-sm">
                                <thead class="bg-gray-50/60 text-[11px] font-bold text-gray-500 uppercase tracking-wider border-b border-gray-100">
                                    <tr>
                                        <th class="px-5 py-3 w-52">Hari &amp; Tanggal</th>
                                        <th class="px-5 py-3">Catatan To-Do List</th>
                                        <th class="px-5 py-3 w-24 text-center">BPU</th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-gray-100">
                                    @foreach($note['entries'] as $entry)
                                        <tr class="{{ $entry['has_todo'] ? 'bg-white hover:bg-green-50/30' : 'bg-gray-50/40' }} transition-colors align-top">
                                            <td class="px-5 py-3.5 whitespace-nowrap">
                                                <div class="font-bold text-gray-800">{{ $entry['day_name'] }}</div>
                                                <div class="text-xs text-gray-500">{{ $entry['short_date'] }}</div>
                                            </td>
                                            <td class="px-5 py-3.5 whitespace-normal">
                                                @if($entry['has_todo'])
                                                    <div class="text-sm text-gray-700 leading-relaxed whitespace-pre-line border-l-2 border-green-400 pl-3">{{ $entry['summary'] }}</div>
                                                @else
                                                    <span class="inline-block text-sm font-bold text-gray-400">-</span>
                                                @endif
                                            </td>
                                            <td class="px-5 py-3.5 text-center whitespace-nowrap">
                                                @if($entry['has_todo'])
                                                    <span class="inline-flex items-center justify-center px-2.5 py-0.5 rounded-lg text-xs font-bold bg-orange-100 text-orange-800 border border-orange-200">
                                                        {{ $entry['bpu'] }}
                                                    </span>
                                                @else
                                                    <span class="text-sm font-bold text-gray-400">-</span>
                                                @endif
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>
                @empty
                    <div class="text-center py-14">
                        <div class="inline-flex items-center justify-center w-16 h-16 rounded-2xl bg-gray-100 text-gray-300 mb-4">
                            <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                            </svg>
                        </div>
                        <h3 class="text-base font-bold text-gray-700 mb-1">Belum Ada Peserta Magang</h3>
                        <p class="text-sm text-gray-400">Tidak ditemukan data peserta magang untuk ditampilkan dalam rangkuman mingguan.</p>
                    </div>
                @endforelse
            </div>
        </div>
    </div>
</x-app-layout>
