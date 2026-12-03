@props([
    'title',
    'progress',
    'subtitle' => null,
    'accent' => 'green',
])

@php
    $pctFormatted = rtrim(rtrim(number_format($progress['percentage'], 1, '.', ''), '0'), '.');
    $barWidth = min(100, max(0, $progress['percentage']));
    $isBlue = $accent === 'blue';

    $iconBg = $isBlue ? 'bg-blue-50 text-blue-600' : 'bg-green-50 text-green-600';
    $badgeClass = $isBlue
        ? 'bg-blue-50 text-blue-700 border-blue-200'
        : 'bg-green-50 text-green-700 border-green-200';
    $barGradient = $isBlue
        ? 'linear-gradient(90deg, #3b82f6, #1d4ed8)'
        : 'linear-gradient(90deg, #22c55e, #15803d)';
@endphp

<div class="glass-effect rounded-2xl p-5 border border-white/60 shadow-sm" x-data="{ openBreakdown: false }">
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div class="flex items-start sm:items-center gap-4">
            <div class="stat-icon {{ $iconBg }}">
                <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/>
                </svg>
            </div>
            <div>
                <div class="flex flex-wrap items-center gap-2">
                    <p class="text-xs font-bold text-gray-400 uppercase tracking-widest">{{ $title }}</p>
                    @if(!$progress['is_aggregate'] && !empty($progress['user']))
                        <span class="px-2 py-0.5 rounded-lg text-[11px] font-bold bg-gray-100 text-gray-700 border border-gray-200">
                            {{ $progress['user']->name }}
                        </span>
                    @elseif($progress['is_aggregate'])
                        <span class="px-2 py-0.5 rounded-lg text-[11px] font-bold bg-gray-100 text-gray-700 border border-gray-200">
                            Semua Peserta ({{ $progress['intern_count'] }})
                        </span>
                    @endif
                </div>

                @if(!$progress['is_aggregate'])
                    <div class="flex flex-wrap items-baseline gap-2.5 mt-1">
                        <p class="text-2xl sm:text-3xl font-extrabold text-gray-900 leading-none">
                            {{ $progress['completed_days'] }}
                            <span class="text-base font-bold text-gray-400">/ {{ $progress['total_workdays'] }} Hari</span>
                        </p>
                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-xl text-xs font-extrabold border {{ $badgeClass }}">
                            {{ $pctFormatted }}%
                        </span>
                    </div>
                @else
                    <div class="flex flex-wrap items-baseline gap-2.5 mt-1">
                        <p class="text-2xl sm:text-3xl font-extrabold text-gray-900 leading-none">
                            {{ $pctFormatted }}%
                            <span class="text-sm font-semibold text-gray-500">Rata-rata ({{ $progress['completed_days'] }} / {{ $progress['total_slots'] }} hari)</span>
                        </p>
                    </div>
                @endif

                <p class="text-xs text-gray-500 mt-1.5">
                    Periode: <span class="font-semibold text-gray-700">{{ $progress['period_label'] }}</span>
                    • Hari kerja Senin–Jumat (<span class="font-semibold text-gray-700">{{ $progress['total_workdays'] }} hari</span>)
                    @if($subtitle)
                        • {{ $subtitle }}
                    @endif
                </p>
            </div>
        </div>

        @if($progress['is_aggregate'] && $progress['intern_breakdown']->isNotEmpty())
            <button type="button" @click="openBreakdown = !openBreakdown"
                    class="inline-flex items-center justify-center gap-1.5 px-3.5 py-2 rounded-xl text-xs font-bold bg-white hover:bg-gray-50 text-gray-700 border border-gray-200 shadow-sm transition-colors shrink-0">
                <span x-text="openBreakdown ? 'Tutup Rincian' : 'Rincian Per Peserta'">Rincian Per Peserta</span>
                <svg class="w-4 h-4 transition-transform duration-200" :class="openBreakdown ? 'rotate-180' : ''" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
                </svg>
            </button>
        @elseif(!$progress['is_aggregate'])
            <div class="text-left sm:text-right shrink-0">
                <span class="inline-flex items-center px-3 py-1.5 rounded-xl text-xs font-bold bg-gray-50 text-gray-600 border border-gray-200">
                    Belum terisi: {{ $progress['remaining_days'] }} hari
                </span>
            </div>
        @endif
    </div>

    {{-- Progress Bar --}}
    <div class="mt-4">
        <div class="w-full h-2.5 bg-gray-100 rounded-full overflow-hidden border border-gray-200/60">
            <div class="h-full rounded-full transition-all duration-500" style="width: {{ $barWidth }}%; background: {{ $barGradient }};"></div>
        </div>
    </div>

    {{-- Breakdown Per Peserta (Super Admin All-Interns Mode) --}}
    @if($progress['is_aggregate'] && $progress['intern_breakdown']->isNotEmpty())
        <div x-show="openBreakdown" x-cloak class="mt-4 pt-4 border-t border-gray-200/70">
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-3">
                @foreach($progress['intern_breakdown'] as $item)
                    @php
                        $itemPct = rtrim(rtrim(number_format($item['percentage'], 1, '.', ''), '0'), '.');
                        $itemWidth = min(100, max(0, $item['percentage']));
                    @endphp
                    <div class="bg-white/90 rounded-xl p-3 border border-gray-200/80 shadow-xs">
                        <div class="flex items-center justify-between gap-2 mb-1.5">
                            <p class="text-xs font-bold text-gray-800 truncate">{{ $item['user']->name }}</p>
                            <span class="text-xs font-extrabold {{ $isBlue ? 'text-blue-700' : 'text-green-700' }} shrink-0">
                                {{ $itemPct }}%
                            </span>
                        </div>
                        <div class="w-full h-1.5 bg-gray-100 rounded-full overflow-hidden mb-1.5">
                            <div class="h-full rounded-full" style="width: {{ $itemWidth }}%; background: {{ $barGradient }};"></div>
                        </div>
                        <p class="text-[11px] text-gray-500 font-medium">
                            {{ $item['completed_days'] }} / {{ $item['total_workdays'] }} hari kerja
                        </p>
                    </div>
                @endforeach
            </div>
        </div>
    @endif
</div>
