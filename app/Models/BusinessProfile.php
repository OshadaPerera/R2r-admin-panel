<?php

namespace App\Models;

use App\Models\Concerns\HasTranslations;
use Database\Factories\BusinessProfileFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class BusinessProfile extends Model
{
    /** @use HasFactory<BusinessProfileFactory> */
    use HasFactory, HasTranslations;

    /** @var list<string> */
    protected array $translatable = ['name', 'address', 'donation_instructions'];

    protected $table = 'business_profile';

    protected $fillable = [
        'name',
        'address',
        'phone',
        'email',
        'website',
        'logo',
        'facebook_url',
        'youtube_url',
        'instagram_url',
        'tiktok_url',
        'whatsapp_number',
        'bank_name',
        'account_name',
        'account_number',
        'bank_branch',
        'bank_branch_code',
        'donation_instructions',
    ];

    protected $casts = [
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];
}
