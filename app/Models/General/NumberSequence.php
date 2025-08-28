<?php

namespace App\Models\General;

use App\Models\ModelExtend;

class NumberSequence extends ModelExtend
{
    protected $table = 'g_number_sequences';

    public $timestamps = false;
    public $incrementing = false;

    protected $fillable = [
        'g_module_id',
        'g_company_id',
        'periode',
        'seq_number',
        'is_active',
        'created_by',
        'created_at',
        'param1'
    ];
}
