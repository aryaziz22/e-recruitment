<?php

namespace App\Models\General;

use App\Models\ModelExtend;
use Illuminate\Database\Eloquent\Concerns\HasUlids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Notifications\Notifiable;

class ItemRunningNumber extends ModelExtend
{
    use HasFactory, HasUlids, SoftDeletes, Notifiable;

    protected $table = 'g_item_running_numbers';

    protected $fillable = [
        'code',
        'last_number',
    ];

    public $label = [
        'code' => 'Code',
        'last_number' => 'Last Number'
    ];
}
