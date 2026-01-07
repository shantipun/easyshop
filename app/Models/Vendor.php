<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class Vendor extends Authenticatable
{
    use Notifiable;

    protected $guard = 'vendor';

    /**
     * Mass assignable attributes (MUST match table columns)
     */
    protected $fillable = [
        'fullname',
        'phone',
        'email',
        'address',
        'id_number',
        'business_name',
        'business_type',
        'gst_number',
        'business_category',
        'bank_account_no',
        'payment_method',
        'image',
        'status',
        'password',
    ];

    /**
     * Hidden attributes
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Attribute casting
     */
    protected function casts(): array
    {
        return [
            'password' => 'hashed',
        ];
    }
}
