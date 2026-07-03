<?php

namespace App\Services;

use App\Models\EmailOutbox;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Carbon;

class EmailDispatcher
{
    public function dispatch(): void
    {
        $limits = config('mail_limits');

        $perRequest = (int) $limits['per_request_limit'];
        $dailyLimit = (int) $limits['daily_limit'];
        $cooldown   = (int) ($limits['cooldown_seconds'] ?? 0);

        if ($perRequest <= 0) {
            return;
        }

        DB::transaction(function () use ($limits, $perRequest, $dailyLimit, $cooldown) {

            $now = now();

            $sentToday = EmailOutbox::whereDate('sent_at', Carbon::today())->count();

            $remainingToday = max(0, $dailyLimit - $sentToday);

            $query = EmailOutbox::where('status', 'pending')
                ->orderBy('id')
                ->lockForUpdate();

            $emails = $query->get();

            $sentCount = 0;

            foreach ($emails as $email) {

                $category = $email->category ?? 'system';
                $rules    = $limits['categories'][$category] ?? null;

                if (!$rules) {
                    $this->fail($email, 'Invalid email category');
                    continue;
                }

                // Enforce limits unless bypassed
                if (
                    empty($rules['bypass_limits']) &&
                    ($remainingToday <= 0 || $sentCount >= $perRequest)
                ) {
                    break;
                }

                // Cooldown enforcement
                if ($cooldown > 0 && $sentCount > 0) {
                    sleep($cooldown);
                }

                $this->sendSingle($email);

                $sentCount++;

                if (empty($rules['bypass_limits'])) {
                    $remainingToday--;
                }
            }
        });
    }

    protected function sendSingle(EmailOutbox $email): void
    {
        try {
            Mail::send([], [], function ($message) use ($email) {

                $message->to(
                    $email->to_email,
                    $email->to_name
                )->subject($email->subject);

                if (!empty($email->body_html)) {
                    $message->html($email->body_html);
                } else {
                    $message->text($email->body_text ?? '');
                }
            });

            $email->update([
                'status'  => 'sent',
                'sent_at' => now(),
            ]);

        } catch (\Throwable $e) {
            $this->fail($email, $e->getMessage());
        }
    }

    protected function fail(EmailOutbox $email, string $reason): void
    {
        $email->update([
            'status'         => 'failed',
            'failure_reason' => substr($reason, 0, 2000),
        ]);
    }
}
