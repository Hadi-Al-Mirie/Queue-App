<?php

namespace App\Enums;

enum VerificationCodeType: string
{
    case Registration = 'registration';
    case Login = 'login';
}