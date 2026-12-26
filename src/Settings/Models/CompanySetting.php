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
        'email',
        'phone',
        'website',
        'address',
        'postal_code',
        'city',
        'country',
        'logo',
    ];
}
