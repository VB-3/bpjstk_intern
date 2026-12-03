<?php

namespace App\Http\Controllers\SuperAdmin;

use App\Http\Controllers\Controller;
use App\Models\Todo;
use App\Models\User;
use App\Services\InternshipProgressService;
use Barryvdh\DomPDF\Facade\Pdf;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;

class TodoController extends Controller
{
    public function index(InternshipProgressService $progressService)
    {
        $query = Todo::with('user');

        if (request()->filled('date')) {
            $query->where('date', request('date'));
        }

        if (request()->filled('user_id')) {
            $query->where('user_id', request('user_id'));
        }

        $todos = $query->orderBy('date', 'desc')->paginate(15)->appends(request()->only(['date', 'user_id']));
        $interns = User::where('role', 'intern')->orderBy('name')->get();
        $selectedUserId = request()->filled('user_id') ? (int) request('user_id') : null;
        $todoProgress = $progressService->getTodoStats($selectedUserId);
        
        return view('superadmin.todos.index', compact('todos', 'interns', 'todoProgress'));
    }

    public function weekly(Request $request)
    {
        $data = $this->buildWeeklySummary($request);

        return view('superadmin.todos.weekly', $data);
    }

    public function weeklyPdf(Request $request)
    {
        if (function_exists('set_time_limit')) {
            @set_time_limit(120);
        }

        $data = $this->buildWeeklySummary($request);

        try {
            if (!class_exists(Pdf::class)) {
                throw new \RuntimeException('Package barryvdh/laravel-dompdf belum terpasang di server.');
            }

            if (!is_dir(base_path('public'))) {
                config(['dompdf.public_path' => is_dir(public_path()) ? public_path() : base_path()]);
            }

            $fontDir = $this->resolveWritableDir([storage_path('fonts'), sys_get_temp_dir()]);
            $tempDir = $this->resolveWritableDir([storage_path('framework/cache'), sys_get_temp_dir()]);

            $pdf = Pdf::loadView('superadmin.todos.weekly-pdf', $data)
                ->setPaper('a4', 'portrait')
                ->setOption('font_dir', $fontDir)
                ->setOption('font_cache', $fontDir)
                ->setOption('temp_dir', $tempDir)
                ->setOption('enable_font_subsetting', true);

            $slugSuffix = $data['selectedUser']
                ? '-' . Str::slug($data['selectedUser']->name)
                : '-semua-peserta';

            $filename = 'note-todo-mingguan-' . $data['weekValue'] . $slugSuffix . '.pdf';

            if ($request->boolean('preview')) {
                return $pdf->stream($filename);
            }

            return $pdf->download($filename);
        } catch (\Throwable $e) {
            Log::error('Weekly PDF generation failed: ' . $e->getMessage(), [
                'exception' => $e,
            ]);

            $data['isPrintFallback'] = true;
            $data['autoPrint'] = !$request->boolean('preview');

            return response()->view('superadmin.todos.weekly-pdf', $data);
        }
    }

    private function resolveWritableDir(array $candidates): string
    {
        foreach ($candidates as $dir) {
            try {
                File::ensureDirectoryExists($dir);
                if (is_dir($dir) && is_writable($dir)) {
                    return $dir;
                }
            } catch (\Throwable $e) {
                continue;
            }
        }

        return sys_get_temp_dir();
    }

    private function buildWeeklySummary(Request $request): array
    {
        $weekStart = $this->resolveWeekStart($request->input('week'));
        $weekEnd = $weekStart->copy()->addDays(4); // Senin - Jumat (5 hari kerja)

        $weekValue = $weekStart->format('o-\WW');
        $prevWeek = $weekStart->copy()->subWeek()->format('o-\WW');
        $nextWeek = $weekStart->copy()->addWeek()->format('o-\WW');
        $currentWeek = now()->startOfWeek(Carbon::MONDAY)->format('o-\WW');

        $days = collect(range(0, 4))->map(function (int $offset) use ($weekStart) {
            $date = $weekStart->copy()->addDays($offset)->locale('id');

            return [
                'date' => $date->toDateString(),
                'day_name' => $date->translatedFormat('l'),
                'short_date' => $date->translatedFormat('d M Y'),
                'full_date' => $date->translatedFormat('l, d F Y'),
            ];
        });

        $interns = User::where('role', 'intern')->orderBy('name')->get();
        $selectedUserId = $request->filled('user_id') ? (int) $request->input('user_id') : null;
        $selectedUser = $selectedUserId ? $interns->firstWhere('id', $selectedUserId) : null;

        $targetInterns = $selectedUserId
            ? ($selectedUser ? collect([$selectedUser]) : collect())
            : $interns;

        $todosByUserAndDate = collect();
        if ($targetInterns->isNotEmpty()) {
            $todosByUserAndDate = Todo::whereIn('user_id', $targetInterns->pluck('id'))
                ->whereBetween('date', [$weekStart->toDateString(), $weekEnd->toDateString()])
                ->orderBy('date')
                ->orderBy('id')
                ->get()
                ->groupBy(function (Todo $todo) {
                    $dateKey = $todo->date instanceof Carbon
                        ? $todo->date->toDateString()
                        : Carbon::parse($todo->date)->toDateString();

                    return $todo->user_id . '|' . $dateKey;
                });
        }

        $totalFilled = 0;
        $totalMissing = 0;

        $weeklyNotes = $targetInterns->map(function (User $intern) use ($days, $todosByUserAndDate, &$totalFilled, &$totalMissing) {
            $filledCount = 0;
            $totalBpu = 0;

            $entries = $days->map(function (array $day) use ($intern, $todosByUserAndDate, &$filledCount, &$totalBpu, &$totalFilled, &$totalMissing) {
                $key = $intern->id . '|' . $day['date'];
                $dayTodos = $todosByUserAndDate->get($key);

                if ($dayTodos && $dayTodos->isNotEmpty()) {
                    $filledCount++;
                    $totalFilled++;
                    $bpuSum = (int) $dayTodos->sum('bpu_achievement');
                    $totalBpu += $bpuSum;

                    return [
                        'date' => $day['date'],
                        'day_name' => $day['day_name'],
                        'short_date' => $day['short_date'],
                        'full_date' => $day['full_date'],
                        'has_todo' => true,
                        'summary' => $dayTodos->pluck('summary')->implode("\n\n"),
                        'bpu' => $bpuSum,
                    ];
                }

                $totalMissing++;

                return [
                    'date' => $day['date'],
                    'day_name' => $day['day_name'],
                    'short_date' => $day['short_date'],
                    'full_date' => $day['full_date'],
                    'has_todo' => false,
                    'summary' => '-',
                    'bpu' => null,
                ];
            });

            return [
                'user' => $intern,
                'entries' => $entries,
                'filled_count' => $filledCount,
                'empty_count' => 5 - $filledCount,
                'total_bpu' => $totalBpu,
            ];
        })->values();

        $periodLabel = $weekStart->copy()->locale('id')->translatedFormat('d F Y')
            . ' – '
            . $weekEnd->copy()->locale('id')->translatedFormat('d F Y');

        $weekNumber = (int) $weekStart->format('W');
        $weekYear = (int) $weekStart->format('o');
        $totalSlots = $weeklyNotes->count() * 5;

        $notePlainText = $this->formatPlainTextNote($periodLabel, $weekNumber, $weekYear, $weeklyNotes);

        return compact(
            'weekStart',
            'weekEnd',
            'weekValue',
            'prevWeek',
            'nextWeek',
            'currentWeek',
            'weekNumber',
            'weekYear',
            'periodLabel',
            'days',
            'interns',
            'selectedUser',
            'weeklyNotes',
            'totalSlots',
            'totalFilled',
            'totalMissing',
            'notePlainText'
        );
    }

    private function resolveWeekStart(?string $weekParam): Carbon
    {
        if ($weekParam && preg_match('/^(\d{4})-W(\d{2})$/', trim($weekParam), $matches)) {
            $year = (int) $matches[1];
            $week = (int) $matches[2];

            if ($week >= 1 && $week <= 53) {
                return Carbon::now()->setISODate($year, $week, 1)->startOfDay();
            }
        }

        return now()->startOfWeek(Carbon::MONDAY)->startOfDay();
    }

    private function formatPlainTextNote(string $periodLabel, int $weekNumber, int $weekYear, $weeklyNotes): string
    {
        $lines = [
            "NOTE RANGKUMAN TO-DO LIST MINGGUAN",
            "Minggu ke-{$weekNumber} ({$weekYear}) | {$periodLabel} (Senin - Jumat)",
            str_repeat('=', 56),
        ];

        if ($weeklyNotes->isEmpty()) {
            $lines[] = 'Tidak ada data peserta.';
            return implode("\n", $lines);
        }

        foreach ($weeklyNotes as $index => $note) {
            $user = $note['user'];
            $nimPart = $user->nim ? " ({$user->nim})" : '';
            $lines[] = '';
            $lines[] = ($index + 1) . ". {$user->name}{$nimPart} [{$note['filled_count']}/5 hari terisi]";
            $lines[] = str_repeat('-', 56);

            foreach ($note['entries'] as $entry) {
                $content = $entry['has_todo']
                    ? str_replace(["\r\n", "\r", "\n"], "\n   ", trim($entry['summary']))
                    : '-';
                $lines[] = "• {$entry['full_date']}:";
                $lines[] = "   {$content}";
            }
        }

        return implode("\n", $lines);
    }

    public function edit(Todo $todo)
    {
        $todo->load('user');
        return view('superadmin.todos.edit', compact('todo'));
    }

    public function update(Request $request, Todo $todo)
    {
        $request->validate([
            'summary' => 'required|string',
            'bpu_achievement' => 'nullable|integer|min:0',
            'date' => 'required|date',
        ]);

        $todo->update([
            'summary' => $request->summary,
            'bpu_achievement' => $request->bpu_achievement ?? 0,
            'date' => $request->date,
        ]);

        return redirect()->route('superadmin.todos.index')->with('success', 'Data To-Do List berhasil diperbarui.');
    }

    public function destroy(Todo $todo)
    {
        $todo->delete();
        return redirect()->route('superadmin.todos.index')->with('success', 'Data To-Do List berhasil dihapus.');
    }
}
