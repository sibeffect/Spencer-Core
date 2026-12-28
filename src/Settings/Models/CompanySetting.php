<?php

namespace Sibeffect\SpencerCore\Settings\Models;

use Illuminate\Database\Eloquent\Model;

class CompanySetting extends Model
{
    protected $table = 'company_settings';

    /**
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'legal_name',
        'email',
        'phone',
        'website',
        'address',
        'address_complement',
        'postal_code',
        'city',
        'country',
        'logo',
    ];
}
