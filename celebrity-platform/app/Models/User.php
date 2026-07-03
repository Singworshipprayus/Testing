<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Spatie\Permission\Traits\HasRoles;
use App\Models\EmailOutbox;
use Illuminate\Auth\Notifications\VerifyEmail;
use Illuminate\Auth\Notifications\ResetPassword;
use App\Models\SupportTransaction;

class User extends Authenticatable
{
    use HasFactory, Notifiable, HasRoles;

    protected $fillable = [
    'name',
    'email',
    'password',
    'is_active',
];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected $casts = [
        'email_verified_at' => 'datetime',
        'password' => 'hashed',
    ];

    public function notify($instance)
    {
        if ($instance instanceof VerifyEmail) {
            $this->queueVerifyEmail($instance);
            return;
        }

        if ($instance instanceof ResetPassword) {
            $this->queueResetPassword($instance);
            return;
        }

        parent::notify($instance);
    }

    protected function queueVerifyEmail(VerifyEmail $notification): void
    {
        $url = $notification->toMail($this)->actionUrl ?? null;

        EmailOutbox::create([
            'to_email' => $this->email,
            'to_name' => $this->name,
            'subject' => 'Verify Email Address',
            'body_html' => view('emails.auth.verify', [
                'user' => $this,
                'url' => $url,
            ])->render(),
            'category' => 'critical',
        ]);
    }

    protected function queueResetPassword(ResetPassword $notification): void
    {
        $url = $notification->toMail($this)->actionUrl ?? null;

        EmailOutbox::create([
            'to_email' => $this->email,
            'to_name' => $this->name,
            'subject' => 'Reset Password Notification',
            'body_html' => view('emails.auth.reset', [
                'user' => $this,
                'url' => $url,
            ])->render(),
            'category' => 'critical',
        ]);
    }

public function scopeActive($query)
{
    return $query->where('is_active', true);
}

public function scopeInactive($query)
{
    return $query->where('is_active', false);
}

public function supportTransactions()
{
    return $this->hasMany(SupportTransaction::class);
}
}
