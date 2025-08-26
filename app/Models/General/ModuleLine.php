<?php

namespace App\Models\General;

use App\Models\ModelExtend;
use Illuminate\Database\Eloquent\Concerns\HasUlids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Notifications\Notifiable;

class ModuleLine extends ModelExtend
{
    use HasUlids, HasFactory, Notifiable;

    protected $table = 'g_module_lines';
    public $timestamps = false;

    protected $fillable = [
        'name',
        'table_name',
        'column_name',
        'column_reference',
        'column_value',
        'g_module_id',
    ];

    public $label = [
        'name' => 'Attribute Name',
        'table_name' => 'Table Reference',
        'column_name' => 'Column Name',
        'column_reference' => 'Column Reference',
        'column_value' => 'Column Value Reference',
        'g_module_id' => 'Module Name',
        'module.description' => 'Module Name',
    ];

    public function module() {
        return $this->belongsTo(Module::class, 'id', 'g_module_id');
    }
}
