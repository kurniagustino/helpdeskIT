<?php

namespace App\Filament\Pages\Auth;

use Filament\Auth\Pages\Login as BaseLogin;

class CustomLogin extends BaseLogin
{
    protected static string $layout = 'filament.pages.auth.layout';
    protected string $view = 'filament.pages.auth.login';
}
