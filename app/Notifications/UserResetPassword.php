<?php

declare(strict_types=1);

namespace App\Notifications;

use Illuminate\Auth\Notifications\ResetPassword;

final class UserResetPassword extends ResetPassword
{
    public function __construct($token, private readonly string $routeName)
    {
        parent::__construct($token);
    }

    protected function resetUrl($notifiable): string
    {
        return route($this->routeName, [
            'token' => $this->token,
            'email' => $notifiable->getEmailForPasswordReset(),
        ]);
    }
}
