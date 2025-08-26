<?php

namespace App\Models\General\Setting;

use App\Models\ModelExtend;
use Illuminate\Database\Eloquent\Concerns\HasUlids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Notifications\Notifiable;

class ApprovalLineParamMulti extends ModelExtend
{
    use HasUlids, HasFactory, Notifiable;

    protected $table = 'g_approval_line_param_multis';
    public $timestamps = false;

    protected $fillable = [
        'value',
        'value_name',
        'line_no',
        'g_approval_id',
        'g_approval_line_id',
        'g_approval_line_param_id',
    ];
    public $label = [];

    public function approval(){
        return $this->belongsTo(Approval::class, 'id', 'g_approval_id');
    }

    public function line() {
        return $this->belongsTo(ApprovalLine::class, 'id', 'g_approval_line_id');
    }

    public function param() {
        return $this->belongsTo(ApprovalLineParam::class, 'id', 'g_approval_line_param_id');
    }
}
