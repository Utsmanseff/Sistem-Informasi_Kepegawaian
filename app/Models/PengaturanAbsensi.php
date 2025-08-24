<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PengaturanAbsensi extends Model
{
    use HasFactory;

    protected $table = 'pengaturan_absensi';

    protected $fillable = [
        'kunci',
        'nilai',
        'deskripsi',
    ];

    /**
     * Helper static method to get a setting value from the database.
     * It attempts to cast the value to its appropriate PHP type.
     *
     * @param string $key The key of the setting to retrieve.
     * @param mixed $default The default value to return if the setting is not found.
     * @return mixed The setting value, casted to its appropriate type, or the default value.
     */
    public static function getSetting(string $key, $default = null): mixed
    {
        $setting = self::where('kunci', $key)->first();

        if ($setting) {
            if (in_array(strtolower($setting->nilai), ['true', 'false'])) {
                return filter_var($setting->nilai, FILTER_VALIDATE_BOOLEAN);
            }
            // Integers
            if (preg_match('/^\d+$/', $setting->nilai)) { 
                return (int) $setting->nilai;
            }
            // Floats/Decimals
            if (is_numeric($setting->nilai)) { 
                return (float) $setting->nilai;
            }
            if (str_starts_with($setting->nilai, '[') || str_starts_with($setting->nilai, '{')) {
                $decoded = json_decode($setting->nilai, true);
                if (json_last_error() === JSON_ERROR_NONE) {
                    return $decoded;
                }
            }
            return $setting->nilai;
        }

        return $default;
    }
}