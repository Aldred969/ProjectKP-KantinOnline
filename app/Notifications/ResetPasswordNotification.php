<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class ResetPasswordNotification extends Notification
{
    use Queueable;

    public function __construct(public readonly string $token)
    {
    }

    /**
     * @return array<int, string>
     */
    public function via(object $notifiable): array
    {
        return ['mail'];
    }

    public function toMail(object $notifiable): MailMessage
    {
        $resetUrl = url(route('password.reset', [
            'token' => $this->token,
            'email' => $notifiable->getEmailForPasswordReset(),
        ], false));

        // Pada mode lokal dengan MAIL_MAILER=log, simpan URL simulasi ke session agar mudah diuji tanpa SMTP eksternal.
        if (app()->isLocal() && config('mail.default') === 'log' && session()->isStarted()) {
            session()->flash('local_reset_url', $resetUrl);
        }

        $expireMinutes = (int) config('auth.passwords.' . config('auth.defaults.passwords') . '.expire', 60);

        return (new MailMessage)
            ->subject('Permintaan Reset Kata Sandi - Booth Online UMKM UNSADA')
            ->greeting('Halo, ' . ($notifiable->name ?? 'Pengguna') . '!')
            ->line('Kami menerima permintaan pengaturan ulang kata sandi untuk akun Booth Online UMKM Anda.')
            ->action('Atur Ulang Kata Sandi', $resetUrl)
            ->line('Tautan reset kata sandi ini hanya berlaku selama ' . $expireMinutes . ' menit.')
            ->line('Apabila Anda tidak merasa mengajukan permintaan ini, silakan abaikan email ini dan kata sandi Anda tetap aman.');
    }
}
