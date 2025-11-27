<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\Schedule;
use App\Models\Notification;
use Illuminate\Support\Facades\Mail;
use App\Mail\ScheduleWarningMail;
use Carbon\Carbon;

class SendScheduleWarning extends Command
{
    protected $signature = 'schedule:check-warning';
    protected $description = 'Send email warning 2 days before schedule end date';

    public function handle()
    {
        $targetDate = Carbon::now()->addDays(2)->format('Y-m-d');

        $schedules = Schedule::where('end_date', $targetDate)
            ->where('is_active', true)
            ->get();

        foreach ($schedules as $schedule) {
            $user = $schedule->user;

            if ($user && $user->email) {
                Mail::to($user->email)->send(new ScheduleWarningMail($schedule));
            }

            if ($user) {
                Notification::create([
                    'user_id' => $user->id,
                    'title' => 'Jadwal akan berakhir 2 hari lagi',
                    'message' => 'Jadwal periode ' . ucfirst($schedule->period) . ' akan berakhir pada ' . Carbon::parse($schedule->end_date)->format('d M Y') . '.',
                    'type' => 'reminder',
                    'due_date' => $schedule->end_date,
                    'related_type' => 'schedule',
                    'related_id' => $schedule->id,
                ]);
            }
        }

        return Command::SUCCESS;
    }
}
