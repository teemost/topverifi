<?php
namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AdminUser;
use App\Models\Setting;
use App\Models\User;
use App\Services\XmasEmailService;
use Illuminate\Http\Request;

class XmasEmailController extends Controller
{
    /** Shows exactly what users will receive, with an approve button. */
    public function preview()
    {
        $html     = XmasEmailService::render(new User(['name' => 'Ada']));
        $subject  = XmasEmailService::subject();
        $approved = Setting::get('xmas_email_approved', '0') === '1';
        $approvedAt = Setting::get('xmas_email_approved_at', '');
        $bar = '<div style="position:sticky;top:0;z-index:10;background:#0f172a;color:#e2e8f0;font-family:sans-serif;padding:14px 18px;border-bottom:1px solid #334155">'
             . '<div style="font-size:13px;margin-bottom:8px"><b>Subject today:</b> ' . e($subject) . '</div>'
             . ($approved
                 ? '<span style="color:#4ade80;font-size:13px">✔ Approved ' . e($approvedAt) . '</span> '
                 : '<form method="POST" action="' . route('admin.xmas-email.approve') . '" style="display:inline">' . csrf_field()
                   . '<button style="background:#16a34a;color:#fff;border:0;border-radius:8px;padding:8px 14px;font-weight:600;cursor:pointer">Approve this email</button></form> ')
             . ' <a href="' . route('admin.settings') . '" style="color:#38bdf8;font-size:13px;margin-left:10px">Back to settings</a></div>';
        return response($bar . $html);
    }

    public function approve()
    {
        Setting::set('xmas_email_approved', '1');
        Setting::set('xmas_email_approved_at', now('Africa/Lagos')->format('Y-m-d H:i') . ' WAT');
        return redirect()->route('admin.settings')->with('success', 'Christmas email approved. It will send daily while the switch is on.');
    }

    public function test(Request $request)
    {
        if (!XmasEmailService::smtpReady()) {
            return back()->with('error', 'Set up SMTP in Email Settings first.');
        }
        $admin = AdminUser::find(session('admin_id'));
        $to    = $request->input('test_email') ?: ($admin->email ?? Setting::get('support_email', ''));
        if (!filter_var($to, FILTER_VALIDATE_EMAIL)) {
            return back()->with('error', 'No valid email to send the test to.');
        }
        try {
            $user = new User(['name' => 'Ada', 'email' => $to]);
            XmasEmailService::sendTo($user, $to);
            return back()->with('success', 'Test Christmas email sent to ' . $to . '.');
        } catch (\Throwable $e) {
            return back()->with('error', 'Test email failed: ' . $e->getMessage());
        }
    }
}
