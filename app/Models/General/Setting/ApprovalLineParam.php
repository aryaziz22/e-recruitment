<?php

namespace App\Models\General\Setting;

use App\Models\General\Module;
use App\Models\General\ModuleLine;
use App\Models\ModelExtend;
use Illuminate\Database\Eloquent\Concerns\HasUlids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Notifications\Notifiable;
use Illuminate\Support\Facades\DB;

class ApprovalLineParam extends ModelExtend
{
    use HasUlids, HasFactory, Notifiable;

    protected $table = 'g_approval_line_params';
    public $timestamps = false;

    const VALUE = 'value';
    const MULTIVALUE = 'multivalue';

    protected $fillable = [
        'column_name',
        'type',
        'value',
        'value_name',
        'line_no',
        'g_approval_id',
        'g_approval_line_id',
    ];
    public $label = [];

    public function approval(){
        return $this->belongsTo(Approval::class, 'id', 'g_approval_id');
    }

    public function line() {
        return $this->belongsTo(ApprovalLine::class, 'id', 'g_approval_line_id');
    }

    public function multi() {
        return $this->hasMany(ApprovalLineParamMulti::class, 'g_approval_line_param_id', 'id');
    }

    public function isMulti() {
        return $this->type === $this::MULTIVALUE;
    }

    public function reference($column_name) {
        $model = DB::table($this->table)->join('g_approvals', 'g_approval_line_params.g_approval_id', '=', 'g_approvals.id')
            ->select('g_approvals.g_module_id')
            ->where('g_approval_line_params.column_name', $column_name)
            ->first();
        $module = ModuleLine::where([
                'g_module_id' => $model->g_module_id,
                'column_reference' => $column_name
            ])->first();
        return $module;
    }

    public function refColumn(){
        if($this->column_name){
            return $this->reference($this->column_name)->column_name;
        }
    }

    public function refTable(){
        if($this->column_name){
            return $this->reference($this->column_name)->table_name;
        }
    }

    public function refValue(){
        if($this->column_name){
            return $this->reference($this->column_name)->column_value;
        }
    }

    public function refName(){
        if($this->column_name){
            return $this->reference($this->column_name)->name;
        }
    }
}
