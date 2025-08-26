<?php

namespace App\Models\General;

use App\Models\ModelExtend;
use Illuminate\Database\Eloquent\Concerns\HasUlids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Notifications\Notifiable;

class RunningNumber extends ModelExtend
{
    use HasFactory, HasUlids, SoftDeletes, Notifiable;

    protected $table = 'g_running_numbers';

    protected $fillable = [
        'g_module_id',
        'g_company_id',
        'format_number',
        'created_by',
        'updated_by'
    ];

    public $label = [
        'g_module_id' => 'Module',
        'module.description' => 'Module',
        'format_number' => 'Format Number'
    ];

    public function module() {
        return $this->hasOne(Module::class, 'id', 'g_module_id');
    }

    public function findByModule($module) {
        return $this->where('g_module_id', $module)->company()->first();
    }
}
