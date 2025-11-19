<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class VisaApplication extends Model
{
    use HasFactory;

    protected $fillable = [
        'first_name',
        'last_name',
        'email',
        'phone',
        'departure_date',
        'return_date',
        'destination_country',
        'passport_country',
        'passport_number',
        'passport_file_path',
        'message',
        'terms_accepted',
        'status',
        'application_number'
    ];

    protected $casts = [
        'departure_date' => 'date',
        'return_date' => 'date',
        'terms_accepted' => 'boolean',
    ];

    protected static function boot()
    {
        parent::boot();

        static::creating(function ($model) {
            $model->application_number = 'VISA' . date('Ymd') . str_pad(rand(0, 9999), 4, '0', STR_PAD_LEFT);
        });
    }

    public function getFullNameAttribute()
    {
        return $this->first_name . ' ' . $this->last_name;
    }
}