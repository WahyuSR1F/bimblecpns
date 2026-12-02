<?php

namespace App\Models;

use Database\Factories\UserProfileFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class UserProfile extends Model
{
    /** @use HasFactory<UserProfileFactory> */
    use HasFactory;

    /**
     * @var list<string>
     */
    protected $fillable = [
        'user_id',
        'photo_path',
        'birth_date',
        'gender',
        'province',
        'city',
        'education_level',
        'major',
        'gpa',
        'target_position',
        'target_score',
        'registration_path',
        'notif_whatsapp',
        'notif_email',
        'notif_bkn',
        'two_factor_enabled',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'birth_date' => 'date',
            'gpa' => 'decimal:2',
            'target_score' => 'integer',
            'notif_whatsapp' => 'boolean',
            'notif_email' => 'boolean',
            'notif_bkn' => 'boolean',
            'two_factor_enabled' => 'boolean',
        ];
    }

    /**
     * @return array<string, string>
     */
    public static function genders(): array
    {
        return [
            'L' => 'Laki-laki',
            'P' => 'Perempuan',
        ];
    }

    /**
     * @return array<string, string>
     */
    public static function educationLevels(): array
    {
        return [
            'D3' => 'Diploma III (D3)',
            'D4' => 'Diploma IV (D4)',
            'S1' => 'Sarjana (S1)',
            'S2' => 'Magister (S2)',
            'S3' => 'Doktor (S3)',
        ];
    }

    /**
     * @return array<string, string>
     */
    public static function registrationPaths(): array
    {
        return [
            'umum' => 'Formasi Umum',
            'cumlaude' => 'Cumlaude / Lulusan Terbaik',
            'disabilitas' => 'Penyandang Disabilitas',
            'papua' => 'Putra/Putri Papua & Papua Barat',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function genderLabel(): ?string
    {
        return self::genders()[$this->gender] ?? null;
    }

    public function educationLevelLabel(): ?string
    {
        return self::educationLevels()[$this->education_level] ?? null;
    }

    public function registrationPathLabel(): ?string
    {
        return self::registrationPaths()[$this->registration_path] ?? null;
    }
}
