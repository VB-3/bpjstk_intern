<?php

namespace App\Services;

use App\Models\Attendance;
use App\Models\Todo;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Support\Collection;

class InternshipProgressService
{
    /**
     * Ambil informasi periode magang beserta daftar hari kerja (Senin - Jumat).
     */
    public function getPeriod(): array
    {
        $start = Carbon::parse(config('internship.start_date', '2026-10-22'))->startOfDay();
        $end = Carbon::parse(config('internship.end_date', '2026-12-18'))->startOfDay();

        if ($end->lt($start)) {
            [$start, $end] = [$end, $start];
        }

        $workdays = [];
        for ($cursor = $start->copy(); $cursor->lte($end); $cursor->addDay()) {
            if ($cursor->isWeekday()) {
                $workdays[] = $cursor->toDateString();
            }
        }

        $periodLabel = $start->copy()->locale('id')->translatedFormat('d M Y')
            . ' – '
            . $end->copy()->locale('id')->translatedFormat('d M Y');

        return [
            'start' => $start,
            'end' => $end,
            'start_date' => $start->toDateString(),
            'end_date' => $end->toDateString(),
            'period_label' => $periodLabel,
            'workdays' => $workdays,
            'workday_set' => array_flip($workdays),
            'total_workdays' => count($workdays),
        ];
    }

    /**
     * Hitung progres To-Do List untuk 1 peserta atau ringkasan semua peserta.
     */
    public function getTodoStats(?int $userId = null): array
    {
        $period = $this->getPeriod();

        if ($userId !== null) {
            $dates = Todo::where('user_id', $userId)
                ->whereBetween('date', [$period['start_date'], $period['end_date']])
                ->pluck('date');

            $completed = $this->countUniqueWorkdays($dates, $period['workday_set']);

            return $this->formatSingleStats($completed, $period, User::find($userId));
        }

        $interns = User::where('role', 'intern')->orderBy('name')->get();
        $todosByUser = Todo::whereIn('user_id', $interns->pluck('id'))
            ->whereBetween('date', [$period['start_date'], $period['end_date']])
            ->get(['user_id', 'date'])
            ->groupBy('user_id');

        return $this->formatAggregateStats($interns, $todosByUser, $period);
    }

    /**
     * Hitung progres Absensi Harian (type = 'harian') untuk 1 peserta atau ringkasan semua peserta.
     */
    public function getAttendanceStats(?int $userId = null): array
    {
        $period = $this->getPeriod();

        if ($userId !== null) {
            $dates = Attendance::where('user_id', $userId)
                ->where('type', 'harian')
                ->whereBetween('date', [$period['start_date'], $period['end_date']])
                ->pluck('date');

            $completed = $this->countUniqueWorkdays($dates, $period['workday_set']);

            return $this->formatSingleStats($completed, $period, User::find($userId));
        }

        $interns = User::where('role', 'intern')->orderBy('name')->get();
        $attendancesByUser = Attendance::whereIn('user_id', $interns->pluck('id'))
            ->where('type', 'harian')
            ->whereBetween('date', [$period['start_date'], $period['end_date']])
            ->get(['user_id', 'date'])
            ->groupBy('user_id');

        return $this->formatAggregateStats($interns, $attendancesByUser, $period);
    }

    private function countUniqueWorkdays(Collection $dates, array $workdaySet): int
    {
        $unique = [];
        foreach ($dates as $date) {
            $dateStr = $date instanceof Carbon
                ? $date->toDateString()
                : Carbon::parse($date)->toDateString();

            if (isset($workdaySet[$dateStr])) {
                $unique[$dateStr] = true;
            }
        }

        return count($unique);
    }

    private function formatSingleStats(int $completed, array $period, ?User $user = null): array
    {
        $total = $period['total_workdays'];
        $percentage = $total > 0 ? round(($completed / $total) * 100, 1) : 0.0;

        $statsByUser = [];
        if ($user) {
            $statsByUser[$user->id] = [
                'user' => $user,
                'completed_days' => $completed,
                'total_workdays' => $total,
                'remaining_days' => max(0, $total - $completed),
                'percentage' => $percentage,
            ];
        }

        return [
            'is_aggregate' => false,
            'user' => $user,
            'completed_days' => $completed,
            'total_workdays' => $total,
            'remaining_days' => max(0, $total - $completed),
            'percentage' => $percentage,
            'period_label' => $period['period_label'],
            'start_date' => $period['start_date'],
            'end_date' => $period['end_date'],
            'intern_breakdown' => collect(),
            'stats_by_user' => $statsByUser,
        ];
    }

    private function formatAggregateStats(Collection $interns, Collection $recordsByUser, array $period): array
    {
        $totalPerIntern = $period['total_workdays'];
        $internCount = $interns->count();
        $totalSlots = $internCount * $totalPerIntern;
        $totalCompleted = 0;

        $breakdown = $interns->map(function (User $intern) use ($recordsByUser, $period, $totalPerIntern, &$totalCompleted) {
            $userDates = ($recordsByUser->get($intern->id) ?? collect())->pluck('date');
            $completed = $this->countUniqueWorkdays($userDates, $period['workday_set']);
            $totalCompleted += $completed;
            $percentage = $totalPerIntern > 0 ? round(($completed / $totalPerIntern) * 100, 1) : 0.0;

            return [
                'user' => $intern,
                'completed_days' => $completed,
                'total_workdays' => $totalPerIntern,
                'remaining_days' => max(0, $totalPerIntern - $completed),
                'percentage' => $percentage,
            ];
        })->values();

        $statsByUser = $breakdown->keyBy(fn (array $item) => $item['user']->id)->all();
        $overallPercentage = $totalSlots > 0 ? round(($totalCompleted / $totalSlots) * 100, 1) : 0.0;

        return [
            'is_aggregate' => true,
            'user' => null,
            'intern_count' => $internCount,
            'completed_days' => $totalCompleted,
            'total_workdays' => $totalPerIntern,
            'total_slots' => $totalSlots,
            'remaining_days' => max(0, $totalSlots - $totalCompleted),
            'percentage' => $overallPercentage,
            'period_label' => $period['period_label'],
            'start_date' => $period['start_date'],
            'end_date' => $period['end_date'],
            'intern_breakdown' => $breakdown,
            'stats_by_user' => $statsByUser,
        ];
    }
}
