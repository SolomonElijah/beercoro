<?php

namespace App\Jobs;

use App\Models\User;
use App\Models\AdminSetting;
use Illuminate\Bus\Queueable;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Log;

class SendEmailNotification
{
    use Dispatchable, Queueable, SerializesModels;

    public function __construct(
        public readonly ?User $user,
        public readonly string $event,
        public readonly array $data = []
    ) {}

    public function handle(): void
    {
        $adminEmail = AdminSetting::get('admin_email', config('mail.from.address'));

        try {
            match ($this->event) {
                'welcome'                => $this->sendToUser('emails.welcome'),
                'deposit_submitted'      => $this->sendToUser('emails.deposit-submitted'),
                'deposit_approved'       => $this->sendToUser('emails.deposit-approved'),
                'deposit_rejected'       => $this->sendToUser('emails.deposit-rejected'),
                'package_purchased'      => $this->sendToUser('emails.package-purchased'),
                'daily_income'           => $this->sendToUser('emails.daily-income'),
                'withdrawal_requested'   => $this->sendToUser('emails.withdrawal-requested'),
                'withdrawal_approved'    => $this->sendToUser('emails.withdrawal-approved'),
                'withdrawal_rejected'    => $this->sendToUser('emails.withdrawal-rejected'),
                'referral_commission'    => $this->sendToUser('emails.referral-commission'),
                'gate_authorization'     => $this->sendToUser('emails.gate-authorization'),
                'admin_gate_auth_alert'  => $this->sendToAdmin($adminEmail, 'emails.admin.gate-auth-alert'),
                'admin_deposit_alert'    => $this->sendToAdmin($adminEmail, 'emails.admin.deposit-alert'),
                'admin_withdrawal_alert' => $this->sendToAdmin($adminEmail, 'emails.admin.withdrawal-alert'),
                'admin_package_alert'    => $this->sendToAdmin($adminEmail, 'emails.admin.package-alert'),
                default                  => null,
            };
        } catch (\Exception $e) {
            Log::error("Email send failed [{$this->event}]: " . $e->getMessage());
        }
    }

    private function sendToUser(string $view): void
    {
        if (!$this->user) return;

        Mail::send($view, array_merge($this->data, ['user' => $this->user]), function ($m) {
            $m->to($this->user->email, $this->user->name)
              ->subject($this->getSubject());
        });
    }

    private function sendToAdmin(string $adminEmail, string $view): void
    {
        if (!$adminEmail) return;

        Mail::send($view, $this->data, function ($m) use ($adminEmail) {
            $m->to($adminEmail)->subject('[Admin] ' . $this->getSubject());
        });
    }

    private function getSubject(): string
    {
        $siteName = AdminSetting::get('site_name', 'BW Beers');

        return match ($this->event) {
            'welcome'                => "{$siteName} — Welcome!",
            'deposit_submitted'      => "{$siteName} — Deposit Received",
            'deposit_approved'       => "{$siteName} — Deposit Approved ✅",
            'deposit_rejected'       => "{$siteName} — Deposit Rejected",
            'package_purchased'      => "{$siteName} — Package Activated",
            'daily_income'           => "{$siteName} — Daily Income Credited",
            'withdrawal_requested'   => "{$siteName} — Withdrawal Request Submitted",
            'withdrawal_approved'    => "{$siteName} — Withdrawal Approved ✅",
            'withdrawal_rejected'    => "{$siteName} — Withdrawal Rejected",
            'referral_commission'    => "{$siteName} — Referral Commission Earned!",
            'gate_authorization'     => "{$siteName} — Your Gate Authorization Code",
            'admin_gate_auth_alert'  => "Gate Auth Fee Submitted — {$siteName}",
            'admin_deposit_alert'    => "New Deposit — {$siteName}",
            'admin_withdrawal_alert' => "New Withdrawal Request — {$siteName}",
            'admin_package_alert'    => "New Package Purchase — {$siteName}",
            default                  => "{$siteName} — Notification",
        };
    }
}
