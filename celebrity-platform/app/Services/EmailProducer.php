<?php

namespace App\Services;

use App\Models\EmailOutbox;

class EmailProducer
{
    public static function critical(array $data): void
    {
        self::write($data, 'critical');
    }

    public static function system(array $data): void
    {
        self::write($data, 'system');
    }

    public static function admin(array $data): void
    {
        self::write($data, 'admin');
    }

    protected static function write(array $data, string $category): void
    {
        EmailOutbox::create([
            'to_email' => $data['to_email'],
            'to_name'  => $data['to_name'] ?? null,
            'subject'  => $data['subject'],
            'body_html'=> $data['body_html'] ?? null,
            'body_text'=> $data['body_text'] ?? null,
            'category' => $category,
            'status'   => 'pending',
            'created_by_admin_id' => $data['admin_id'] ?? null,
        ]);
    }
}
