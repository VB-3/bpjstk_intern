<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between w-full">
            <h2 class="font-bold text-xl text-gray-800 leading-tight flex items-center gap-2">
                <svg class="w-6 h-6 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4"/>
                </svg>
                Kelola To-Do List
            </h2>
            <div class="text-xs font-semibold text-gray-500 bg-gray-100/80 px-3 py-1.5 rounded-xl border border-gray-200">
                Total To-Do: <span class="font-extrabold text-green-700">{{ $todos->total() }}</span>
            </div>
        </div>
    </x-slot>

    <div class="page-wrapper">
        @php
            $weeklyParams = array_filter([
                'user_id' => request('user_id'),
                'week' => request()->filled('date') ? \Carbon\Carbon::parse(request('date'))->format('o-\WW') : null,
            ]);
        @endphp

        {{-- ── Mode Switcher & Quick Export ─────────────────────────────── --}}
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3">
            <div class="inline-flex p-1 bg-white/80 backdrop-blur-md rounded-2xl border border-gray-200/80 shadow-sm w-fit">
                <a href="{{ route('superadmin.todos.index') }}"
                   class="inline-flex items-center gap-2 px-4 py-2 rounded-xl text-xs font-bold bg-green-600 text-white shadow-sm transition-all">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 10h16M4 14h16M4 18h16"/>
                    </svg>
                    Daftar Harian
                </a>
                <a href="{{ route('superadmin.todos.weekly', $weeklyParams) }}"
                   class="inline-flex items-center gap-2 px-4 py-2 rounded-xl text-xs font-bold text-gray-600 hover:text-green-700 hover:bg-green-50/80 transition-all">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                    </svg>
                    Rangkuman Note Mingguan
                </a>
            </div>

            <a href="{{ route('superadmin.todos.weeklyPdf', $weeklyParams) }}"
               class="inline-flex items-center justify-center gap-2 px-4 py-2.5 rounded-xl text-xs font-bold text-white shadow-md shadow-red-200/70 hover:opacity-95 transition-all w-fit"
               style="background: linear-gradient(135deg, #dc2626, #b91c1c);">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                </svg>
                Download PDF Mingguan
            </a>
        </div>
        {{-- ── Progress To-Do List Periode Magang ───────────────────────── --}}
        <x-progress-period-card
            title="Total To-Do List"
            :progress="$todoProgress"
            accent="green"
            filterRoute="superadmin.todos.index"
        />

        {{-- ── Filter Card ──────────────────────────────────────────────── --}}
        <div class="glass-effect rounded-3xl p-6 shadow-md border border-white/60">
            <form method="GET" action="{{ route('superadmin.todos.index') }}" class="grid grid-cols-1 sm:grid-cols-12 gap-4 items-end">
                {{-- Date Filter --}}
                <div class="sm:col-span-4">
                    <label for="date" class="block text-xs font-bold text-gray-600 uppercase tracking-wider mb-2">Tanggal Kegiatan</label>
                    <div class="relative">
                        <div class="absolute inset-y-0 left-3 flex items-center pointer-events-none text-gray-400">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                            </svg>
                        </div>
                        <input type="date" id="date" name="date" value="{{ request('date') }}"
                            class="w-full pl-9 pr-4 py-2.5 border border-gray-200 bg-gray-50 focus:bg-white focus:border-green-500 focus:ring-2 focus:ring-green-200 rounded-xl text-sm font-medium transition-all outline-none">
                    </div>
                </div>

                {{-- Intern User Filter --}}
                <div class="sm:col-span-5">
                    <label for="user_id" class="block text-xs font-bold text-gray-600 uppercase tracking-wider mb-2">Peserta Magang</label>
                    <div class="relative">
                        <div class="absolute inset-y-0 left-3 flex items-center pointer-events-none text-gray-400">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                            </svg>
                        </div>
                        <select id="user_id" name="user_id"
                            class="w-full pl-9 pr-4 py-2.5 border border-gray-200 bg-gray-50 focus:bg-white focus:border-green-500 focus:ring-2 focus:ring-green-200 rounded-xl text-sm font-medium transition-all outline-none">
                            <option value="">Semua Peserta</option>
                            @foreach($interns as $intern)
                                <option value="{{ $intern->id }}" {{ request('user_id') == $intern->id ? 'selected' : '' }}>
                                    {{ $intern->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                </div>

                {{-- Action Buttons --}}
                <div class="sm:col-span-3 flex items-center gap-2">
                    <button type="submit"
                        class="flex-1 inline-flex items-center justify-center gap-2 px-4 py-2.5 rounded-xl font-bold text-sm text-white shadow-md shadow-green-200 hover:shadow-lg transition-all"
                        style="background: linear-gradient(135deg, #16a34a, #15803d);">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 4a1 1 0 011-1h16a1 1 0 011 1v2.586a1 1 0 01-.293.707l-6.414 6.414a1 1 0 00-.293.707V17l-4 4v-6.586a1 1 0 00-.293-.707L3.293 7.293A1 1 0 013 6.586V4z"/>
                        </svg>
                        Filter
                    </button>
                    @if(request()->filled('date') || request()->filled('user_id'))
                        <a href="{{ route('superadmin.todos.index') }}"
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

        {{-- ── Todos Table Card ─────────────────────────────────────────── --}}
        <div class="glass-effect rounded-3xl overflow-hidden shadow-md border border-white/60">
            <div class="flex items-center justify-between px-6 py-5 border-b border-gray-100/70 bg-white/80">
                <div class="flex items-center gap-3">
                    <div class="w-9 h-9 rounded-xl bg-green-100 text-green-600 flex items-center justify-center font-bold">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 10h16M4 14h16M4 18h16"/>
                        </svg>
                    </div>
                    <div>
                        <h3 class="text-base font-extrabold text-gray-900">Daftar Laporan To-Do List</h3>
                        <p class="text-xs text-gray-500 mt-0.5">Pantau ringkasan kegiatan dan capaian kepesertaan BPU harian</p>
                    </div>
                </div>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full min-w-[720px] text-left text-sm">
                    <thead class="bg-gray-50/75 text-xs font-bold text-gray-500 uppercase tracking-wider border-b border-gray-100">
                        <tr>
                            <th class="px-6 py-4">Nama Peserta</th>
                            <th class="px-6 py-4">Link Drive</th>
                            <th class="px-6 py-4">Tanggal</th>
                            <th class="px-6 py-4">Rangkuman Kegiatan</th>
                            <th class="px-6 py-4 text-center">BPU</th>
                            <th class="px-6 py-4 text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100 bg-white/70">
                        @forelse($todos as $todo)
                            <tr class="hover:bg-green-50/40 transition-colors">
                                {{-- Nama Peserta --}}
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <div class="flex items-center gap-3">
                                        <div class="w-10 h-10 rounded-xl bg-gradient-to-br from-green-500 to-emerald-700 text-white font-extrabold text-sm flex items-center justify-center shrink-0 shadow-sm">
                                            {{ strtoupper(substr($todo->user->name ?? '?', 0, 1)) }}
                                        </div>
                                        <div class="min-w-0">
                                            <p class="font-bold text-gray-900 truncate">{{ $todo->user->name ?? 'User Dihapus' }}</p>
                                            @if($todo->user && isset($todoProgress['stats_by_user'][$todo->user->id]))
                                                @php
                                                    $uStat = $todoProgress['stats_by_user'][$todo->user->id];
                                                    $uPct = rtrim(rtrim(number_format($uStat['percentage'], 1, '.', ''), '0'), '.');
                                                @endphp
                                                <span class="inline-flex items-center mt-0.5 mb-1 px-2 py-0.5 rounded-md text-[10px] font-bold bg-green-50 text-green-700 border border-green-200">
                                                    To-Do: {{ $uStat['completed_days'] }}/{{ $uStat['total_workdays'] }} hari ({{ $uPct }}%)
                                                </span>
                                            @endif
                                            <div class="flex items-center gap-1.5 text-xs text-gray-500">
                                                @if(!empty($todo->user->nim))
                                                    <span class="font-mono text-[11px] bg-gray-100 px-1.5 py-0.5 rounded text-gray-600 font-semibold">{{ $todo->user->nim }}</span>
                                                    <span>•</span>
                                                @endif
                                                <span class="truncate">{{ $todo->user->email ?? '-' }}</span>
                                            </div>
                                        </div>
                                    </div>
                                </td>

                                {{-- Link G-Drive --}}
                                <td class="px-6 py-4 whitespace-nowrap">
                                    @if($todo->user && $todo->user->gdrive_link)
                                        <a href="{{ $todo->user->formatted_gdrive_link ?? $todo->user->gdrive_link }}" target="_blank" rel="noopener noreferrer"
                                           class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-xl text-xs font-bold text-blue-700 bg-blue-50 hover:bg-blue-100 border border-blue-200 transition-colors shadow-sm"
                                           title="{{ $todo->user->gdrive_link }}">
                                            <svg class="w-4 h-4 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"/>
                                            </svg>
                                            Buka Drive
                                        </a>
                                    @else
                                        <span class="inline-flex items-center px-2.5 py-1 rounded-lg text-xs font-medium text-gray-400 bg-gray-50 border border-gray-200 italic">
                                            Belum ada link
                                        </span>
                                    @endif
                                </td>

                                {{-- Tanggal --}}
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <div class="font-semibold text-gray-800">
                                        {{ $todo->date ? $todo->date->format('d/m/Y') : '-' }}
                                    </div>
                                    <div class="text-[11px] text-gray-400">
                                        {{ $todo->date ? \Carbon\Carbon::parse($todo->date)->translatedFormat('l') : '' }}
                                    </div>
                                </td>

                                {{-- Rangkuman --}}
                                <td class="px-6 py-4">
                                    <p class="text-gray-700 text-sm leading-relaxed max-w-md line-clamp-2" title="{{ $todo->summary }}">
                                        {{ \Illuminate\Support\Str::limit($todo->summary, 50) }}
                                    </p>
                                </td>

                                {{-- BPU Badge --}}
                                <td class="px-6 py-4 whitespace-nowrap text-center">
                                    <span class="badge bg-orange-100 text-orange-800 border border-orange-200 inline-flex items-center gap-1 font-bold">
                                        <svg class="w-3.5 h-3.5 text-orange-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"/>
                                        </svg>
                                        {{ $todo->bpu_achievement }}
                                    </span>
                                </td>

                                {{-- Aksi --}}
                                <td class="px-6 py-4 whitespace-nowrap text-right text-sm">
                                    <div class="inline-flex items-center gap-1.5">
                                        <a href="{{ route('superadmin.todos.edit', $todo) }}"
                                            class="p-2 rounded-xl text-emerald-600 hover:text-emerald-800 hover:bg-emerald-50 border border-transparent hover:border-emerald-200 transition-colors"
                                            title="Edit To-Do">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                                            </svg>
                                        </a>

                                        <form action="{{ route('superadmin.todos.destroy', $todo) }}" method="POST"
                                            onsubmit="return confirm('Apakah Anda yakin ingin menghapus data To-Do ini?');"
                                            class="inline-block">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit"
                                                class="p-2 rounded-xl text-red-500 hover:text-red-700 hover:bg-red-50 border border-transparent hover:border-red-200 transition-colors"
                                                title="Hapus To-Do">
                                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                                                </svg>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="px-6 py-16 text-center">
                                    <div class="inline-flex items-center justify-center w-16 h-16 rounded-2xl bg-gray-100 text-gray-300 mb-4">
                                        <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/>
                                        </svg>
                                    </div>
                                    <h3 class="text-base font-bold text-gray-700 mb-1">Data To-Do Tidak Ditemukan</h3>
                                    <p class="text-sm text-gray-400">Tidak ada riwayat to-do list yang sesuai dengan kriteria filter saat ini.</p>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            {{-- Pagination --}}
            <div class="px-6 py-4 bg-white/50 border-t border-gray-100/70">
                {{ $todos->links('vendor.pagination.custom') }}
            </div>
        </div>
    </div>
</x-app-layout>
