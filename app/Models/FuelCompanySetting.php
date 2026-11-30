<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class FuelCompanySetting extends Model
{
    protected $table = 'fuel_company_settings';

    protected $fillable = [
        'government_name', 'company_type', 'company_name', 'company_logo',
        'street_address', 'village', 'district', 'regency', 'province', 'postal_code',
        'phone_number', 'email', 'website', 'facebook', 'instagram', 'twitter',
        'youtube', 'linkedin', 'description', 'tax_number',
    ];

    public static function current(): self
    {
        return static::query()->first() ?? new static([
            'company_name' => config('app.name', 'Asseta'),
            'company_type' => 'Perusahaan Daerah Air Minum',
        ]);
    }

    public function fullAddress(): string
    {
        return collect([
            $this->street_address,
            $this->village,
            $this->district,
            $this->regency,
            $this->province,
            $this->postal_code,
        ])->filter()->implode(', ');
    }
}
