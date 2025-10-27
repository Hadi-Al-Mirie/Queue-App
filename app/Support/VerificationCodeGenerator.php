<?php

namespace App\Support;

use App\Enums\VerificationCodeType;
use App\Models\VerificationCode;

class VerificationCodeGenerator
{
    public static function generate(int $userId, VerificationCodeType|string $type, int $length = 6, int $maxAttempts = 10): string
    {
        $typeValue = $type instanceof VerificationCodeType ? $type->value : $type;
        for ($i = 0; $i < $maxAttempts; $i++) {
            $code = str_pad((string) random_int(0, (10 ** $length) - 1), $length, '0', STR_PAD_LEFT);
            $exists = VerificationCode::query()
                ->where('user_id', $userId)
                ->where('type', $typeValue)
                ->where('code', $code)
                ->exists();
            if (!$exists) {
                return $code;
            }
        }
        return self::generate($userId, $type, $length + 1, $maxAttempts);
    }
}
