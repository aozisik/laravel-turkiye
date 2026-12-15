<?php
namespace Aozisik\LaravelTurkiye\Rules;

use Illuminate\Contracts\Validation\Rule;

class VergiKimlikNoRule implements Rule
{
    public function passes($attribute, $value)
    {
        if (!is_scalar($value)) {
            return false;
        }
        $value = (string) $value;
        if (!preg_match('/\A[0-9]{10}\z/', $value)) {
            return false;
        }
        $sum = 0;
        for ($i = 0; $i < 9; $i++) {
            $mod = ($value[$i] + (9 - $i)) % 10;
            $pow = $mod * pow(2, (9 - $i)) % 9;
            $sum += ($mod !== 0 && $pow == 0) ? 9 : $pow;
        }
        $checksum = ($sum % 10 == 0) ? 0 : (10 - ($sum % 10));
        return $checksum == $value[9];
    }

    public function message()
    {
        return trans('turkiye::messages.vkn');
    }
}
