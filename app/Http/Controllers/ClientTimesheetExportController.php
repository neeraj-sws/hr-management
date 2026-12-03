<?php

namespace App\Http\Controllers;

use App\Models\Project;
use App\Services\TimesheetService;
use App\Support\Duration;
use App\Support\XlsxWorkbook;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;

/**
 * The client downloads a month of their own project's timesheet as .xlsx: only the lines shown to them, with
 * their review, and the totals. The developer column follows the project's "client sees developer" setting.
 */
class ClientTimesheetExportController extends Controller
{
    public function __invoke(Request $request, TimesheetService $timesheets)
    {
        $user = $request->user();
        abort_unless($user?->client_id, 403);

        $project = Project::where('client_id', $user->client_id)->findOrFail((int) $request->query('project'));
        $month = (string) $request->query('month', today()->format('Y-m'));
        if (! preg_match('/^\d{4}-\d{2}$/', $month)) $month = today()->format('Y-m');
        $monthLabel = Carbon::createFromFormat('Y-m', $month)->format('M Y');
        $summary = $timesheets->summary($project, $month, true);
        $entries = $timesheets->entries($project, $month, true);
        $showDev = (bool) $project->client_sees_developer;

        $columns = [['Date', 'date', 12], ['Task Details', 'wrap', 60], ['Start Time', 'time', 10], ['End Time', 'time', 10], ['Hours', 'text', 10], ['Billable (min)', 'integer', 13]];
        if ($showDev) $columns[] = ['Developer', 'text', 18];
        array_push($columns, ['Status', 'text', 11], ['Stage', 'text', 9], ['Your review', 'text', 16]);
        $pad = fn (array $row) => array_pad($row, count($columns), '');

        $rows = [];
        foreach ($entries as $e) {
            $review = $summary['approved_at'] || $e->client_approved_at ? 'OK' : ($e->objections->where('status', 'open')->isNotEmpty() ? 'Objection open' : 'Not reviewed');
            $row = [$e->work_date->toDateString(), (string) $e->description, $e->start_time ? substr($e->start_time, 0, 5) : '', $e->end_time ? substr($e->end_time, 0, 5) : '', Duration::words((int) $e->billable_minutes), (int) $e->billable_minutes];
            if ($showDev) $row[] = $e->developer() === '—' ? '' : $e->developer();
            array_push($row, (string) $e->status, (string) $e->stage, $review);
            $rows[] = $row;
        }
        $billable = (int) $summary['billable_minutes'];
        $rows[] = $pad([]);
        $rows[] = $pad(['', ['v' => 'Total billable', 's' => 'title'], '', '', Duration::words($billable), ['v' => $billable, 's' => 'integer']]);
        $rows[] = $pad(['', ['v' => 'Total hours', 's' => 'title'], '', '', '', ['v' => round($billable / 60, 2), 's' => 'currency']]);
        if ($summary['approved_at']) $rows[] = $pad(['', 'Approved by '.$summary['approved_by'].' on '.$summary['approved_at']->format('d M Y')]);

        $path = XlsxWorkbook::toTempFile([['name' => $monthLabel, 'columns' => $columns, 'rows' => $rows]]);
        $file = preg_replace('/[^A-Za-z0-9]+/', '-', trim($project->name.' '.$monthLabel)).'.xlsx';

        return response()->download($path, $file, ['Content-Type' => 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet'])->deleteFileAfterSend(true);
    }
}
