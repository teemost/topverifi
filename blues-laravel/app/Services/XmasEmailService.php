<?php
namespace App\Services;

use App\Http\Controllers\User\VirtualNumberController;
use App\Models\Setting;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\URL;

/**
 * Daily Christmas sale reminder email.
 * Gated by: christmas discount > 0, xmas_email_enabled = '1', xmas_email_approved = '1'.
 */
class XmasEmailService
{
    public const TZ = 'Africa/Lagos';

    private const SUBJECTS = [
        'Your {pct}% off at {site} runs until January 6',
        'A small Christmas thank-you from {site}',
        'Christmas at {site}: {pct}% off every order',
        'Quick reminder: {pct}% off every {site} order',
        'Still on at {site}: {pct}% off until January 6',
        'Your Christmas {pct}% off is still active',
        '{pct}% off at {site} for the holidays',
    ];

    /** Popular services and their prices (old and discounted), cached per day. */
    public static function popularServices(): array
    {
        $key = 'xmas_email_services_' . Carbon::now(self::TZ)->toDateString();
        return Cache::remember($key, 86400, function () {
            try {
                $resp = app(VirtualNumberController::class)
                    ->getServices(new Request(['provider' => 'grizzlysms']));
                $json = $resp->getData(true);
                if (empty($json['success']) || empty($json['data'])) return [];
                $want  = ['wa' => 'WhatsApp', 'tg' => 'Telegram', 'go' => 'Google / Gmail', 'fb' => 'Facebook', 'ig' => 'Instagram', 'tw' => 'Twitter / X'];
                $type  = Setting::get('vn_commission_type', 'flat');
                $value = (float) Setting::get('vn_commission_value', '0');
                $out   = [];
                foreach ($json['data'] as $s) {
                    $id = (string) ($s['serviceId'] ?? '');
                    if (!isset($want[$id])) continue;
                    $api = (float) ($s['cost_ngn'] ?? 0);
                    if ($api <= 0) continue;
                    $comm = $type === 'percent' ? round($api * $value / 100, 2) : $value;
                    $old  = round($api + $comm, 2);
                    $out[$id] = ['name' => $want[$id], 'old' => $old];
                }
                return array_values(array_slice($out, 0, 4));
            } catch (\Throwable $e) {
                Log::warning('XmasEmail popularServices: ' . $e->getMessage());
                return [];
            }
        });
    }

    public static function saleEnd(): Carbon
    {
        $now  = Carbon::now(self::TZ);
        $year = $now->month === 12 ? $now->year + 1 : $now->year;
        return Carbon::create($year, 1, 6, 23, 59, 59, self::TZ);
    }

    public static function daysLeftLabel(): string
    {
        $days = (int) ceil(Carbon::now(self::TZ)->diffInSeconds(self::saleEnd(), false) / 86400);
        return $days <= 1 ? 'Last day' : $days . ' days';
    }

    public static function subject(): string
    {
        $site = Setting::get('site_name', 'TopVerifi');
        $pct  = self::pctLabel();
        $tpl  = self::SUBJECTS[Carbon::now(self::TZ)->dayOfYear % count(self::SUBJECTS)];
        return strtr($tpl, ['{pct}' => $pct, '{site}' => $site, '{days}' => self::daysLeftLabel()]);
    }

    public static function pctLabel(): string
    {
        $pct = Setting::christmasDiscountPercent();
        if ($pct <= 0) $pct = (float) Setting::get('christmas_discount_percent', '10');
        return rtrim(rtrim(number_format($pct, 1), '0'), '.');
    }

    public static function unsubscribeUrl(?User $user): string
    {
        if (!$user || !$user->id) return url('/');
        return URL::signedRoute('xmas.unsubscribe', ['user' => $user->id]);
    }

    public static function render(?User $user): string
    {
        $pctNum = (float) self::pctLabel();
        return view('emails.xmas-sale', [
            'name'        => $user->name ?? 'there',
            'siteName'    => Setting::get('site_name', 'TopVerifi'),
            'pct'         => self::pctLabel(),
            'pctNum'      => $pctNum,
            'daysLeft'    => self::daysLeftLabel(),
            'services'    => [],
            'shopUrl'     => route('dashboard.virtual-numbers'),
            'boostUrl'    => route('dashboard.boosting'),
            'unsubscribe' => self::unsubscribeUrl($user),
        ])->render();
    }

    public static function sendTo(User $user, ?string $overrideEmail = null): void
    {
        $siteName    = Setting::get('site_name', 'TopVerifi');
        $fromAddress = Setting::get('mail_from_address', config('mail.from.address'));
        $fromName    = Setting::get('mail_from_name', $siteName);
        $subject     = self::subject();
        $unsub       = self::unsubscribeUrl($user);
        $to          = $overrideEmail ?: $user->email;

        $plain = "Hi " . ($user->name ?: 'there') . ",\n\n"
               . "Thanks for using {$siteName} this year. As a Christmas thank-you, every purchase on your account is " . self::pctLabel() . "% off until January 6. The discount is applied automatically at checkout.\n\n"
               . "Go to your dashboard: " . route('dashboard.virtual-numbers') . "\n\n"
               . "Merry Christmas,\nThe {$siteName} team\n\n"
               . "You're receiving this because you have an account at {$siteName}. Unsubscribe: {$unsub}\n";
        $replyTo = Setting::get('support_email', '') ?: $fromAddress;

        $html = self::render($user);

        Mail::send([], [], function ($msg) use ($to, $user, $subject, $fromAddress, $fromName, $unsub, $replyTo, $html, $plain) {
            $msg->to($to, $user->name)->from($fromAddress, $fromName)->replyTo($replyTo, $fromName)->subject($subject);
            $msg->html($html);
            $msg->getSymfonyMessage()->text($plain);
            $headers = $msg->getSymfonyMessage()->getHeaders();
            $headers->addTextHeader('List-Unsubscribe', '<' . $unsub . '>');
            $headers->addTextHeader('List-Unsubscribe-Post', 'List-Unsubscribe=One-Click');
        });
    }

    public static function smtpReady(): bool
    {
        return Setting::get('mail_host', '') !== '' && Setting::get('mail_mailer', 'log') !== 'log';
    }

    /** Daily send log: [date => ['sent'=>n,'failed'=>n,'done'=>bool]] newest first. */
    public static function log(): array
    {
        $log = json_decode(Setting::get('xmas_email_log', '[]'), true);
        return is_array($log) ? $log : [];
    }

    public static function writeLog(string $date, int $sent, int $failed, bool $done): void
    {
        $log = self::log();
        $row = $log[$date] ?? ['sent' => 0, 'failed' => 0, 'done' => false];
        $row['sent']   += $sent;
        $row['failed'] += $failed;
        $row['done']    = $done;
        $log[$date] = $row;
        krsort($log);
        Setting::set('xmas_email_log', json_encode(array_slice($log, 0, 45, true)));
    }
}
