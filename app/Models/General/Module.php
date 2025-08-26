<?php

namespace App\Models\General;

use App\Models\ModelExtend;
use Illuminate\Database\Eloquent\Concerns\HasUlids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Notifications\Notifiable;

class Module extends ModelExtend
{
    use HasUlids, HasFactory, SoftDeletes, Notifiable;

    protected $table = 'g_modules';

    protected $fillable = [
        'name',
        'table_name',
        'module_category',
        'category',
        'description',
    ];

    public $label = [
        'name' => 'Module Code',
        'table_name' => 'Table Name',
        'description' => 'Module Name'
    ];

    public function line() {
        return $this->hasMany(ModuleLine::class, 'g_module_id', 'id');
    }

    public static function getModuleID($module_id){
        $module = Module::where('name', $module_id)->first();
        if(empty($module)){
            abort(404, 'Module not found');
        }
        return $module->id;
    }
}
