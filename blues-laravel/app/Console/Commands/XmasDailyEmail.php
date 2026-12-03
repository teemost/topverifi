<?php
namespace App\Console\Commands;

use App\Models\Setting;
use App\Models\User;
use App\Services\XmasEmailService;
use Carbon\Carbon;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Log;

/**
 * Runs every few minutes from the scheduler. Once the daily send time has passed,
 * it mails users in small batches, remembering where it stopped, until everyone
 * opted in has received today's reminder.
 */
class XmasDailyEmail extends Command
{
    protected $signature   = 'xmas:daily-email {--batch=60}';
    protected $description = 'Send the daily Christmas sale reminder email in batches';

    public function handle(): int
    {
        if (Setting::get('xmas_email_enabled', '0') !== '1')  { $this->line('disabled'); return 0; }
        if (Setting::get('xmas_email_approved', '0') !== '1') { $this->line('not approved'); return 0; }
        if (Setting::christmasDiscountPercent() <= 0)         { $this->line('no discount active'); return 0; }
        if (!XmasEmailService::smtpReady())                   { $this->line('smtp not configured'); return 0; }

        $now   = Carbon::now(XmasEmailService::TZ);
        $today = $now->toDateString();
        $time  = Setting::get('xmas_email_time', '10:00');
        if (!preg_match('/^\d{2}:\d{2}$/', $time)) $time = '10:00';
        if ($now->format('H:i') < $time) { $this->line('before send time'); return 0; }

        if (Setting::get('xmas_email_done_date', '') === $today) { $this->line('already sent today'); return 0; }

        // Resume cursor for today
        if (Setting::get('xmas_email_cursor_date', '') !== $today) {
            Setting::set('xmas_email_cursor_date', $today);
            Setting::set('xmas_email_cursor_id', '0');
        }
        $cursor = (int) Setting::get('xmas_email_cursor_id', '0');
        $batch  = max(1, min(200, (int) $this->option('batch')));

        $users = User::where('id', '>', $cursor)
            ->where('email_notifications', true)
            ->where(function ($q) { $q->whereNull('status')->orWhere('status', 'active'); })
            ->whereNotNull('email_verified_at')
            ->orderBy('id')
            ->limit($batch)
            ->get();

        $sent = 0; $failed = 0; $last = $cursor;
        foreach ($users as $user) {
            try {
                XmasEmailService::sendTo($user);
                $sent++;
            } catch (\Throwable $e) {
                $failed++;
                Log::warning('xmas email to user ' . $user->id . ' failed: ' . $e->getMessage());
            }
            $last = $user->id;
            usleep(200000); // ~5 per second, gentle on the mail server
        }
        Setting::set('xmas_email_cursor_id', (string) $last);

        $done = $users->count() < $batch;
        if ($done) Setting::set('xmas_email_done_date', $today);
        XmasEmailService::writeLog($today, $sent, $failed, $done);

        $this->line("sent {$sent}, failed {$failed}" . ($done ? ', done for today' : ', more to go'));
        return 0;
    }
}
