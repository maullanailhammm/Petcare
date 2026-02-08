<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Team extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'role',
        'photo',
        'bio',
        'specialization',
        'experience_years',
        'status',
        'uuid'
    ];

    protected static function boot()
    {
        parent::boot();
        static::creating(function ($model) {
            if (empty($model->uuid)) {
                $model->uuid = (string) Str::uuid();
            }
        });
    }

    /**
     * Get human-readable role name
     */
    public function getRoleNameAttribute()
    {
        $roles = [
            'dokter_hewan' => 'Dokter Hewan',
            'groomer' => 'Groomer',
            'vaksinasi' => 'Vaksinasi',
            'perawat_hewan' => 'Perawat Hewan'
        ];
        return $roles[$this->role] ?? $this->role;
    }
}
