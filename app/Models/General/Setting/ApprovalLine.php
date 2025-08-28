<?php

namespace App\Models\General\Setting;

use App\Models\ModelExtend;
use Illuminate\Database\Eloquent\Concerns\HasUlids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Notifications\Notifiable;

class ApprovalLine extends ModelExtend
{
    use HasUlids, HasFactory, Notifiable;

    protected $table = 'g_approval_lines';
    public $timestamps = false;

    protected $fillable = [
        'name',
        'order_no',
        'g_approval_id'
    ];

    public $label = [
        'name' => 'Name',
        'order_no' => 'Order No'
    ];

    public function approval(){
        return $this->belongsTo(Approval::class, 'id', 'g_approval_id');
    }

    public function param() {
        return $this->hasMany(ApprovalLineParam::class, 'g_approval_line_id', 'id');
    }

    public function detail() {
        return $this->hasMany(ApprovalLineDetail::class, 'g_approval_line_id', 'id');
    }
}
