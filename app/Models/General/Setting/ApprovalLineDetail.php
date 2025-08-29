<?php

namespace App\Models\General\Setting;

use App\Models\ModelExtend;
use Illuminate\Database\Eloquent\Concerns\HasUlids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Notifications\Notifiable;

class ApprovalLineDetail extends ModelExtend
{
    use HasUlids, HasFactory, Notifiable;

    protected $table = 'g_approval_line_details';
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
        return $this->hasMany(ApprovalLineDetailMulti::class, 'g_approval_line_detail_id', 'id');
    }

    public function isMulti() {
        return $this->type === $this::MULTIVALUE;
    }
}
