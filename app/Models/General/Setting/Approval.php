<?php

namespace App\Models\General\Setting;

use App\Models\General\Company;
use App\Models\General\Module;
use App\Models\ModelExtend;
use Illuminate\Database\Eloquent\Concerns\HasUlids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Notifications\Notifiable;

class Approval extends ModelExtend
{
    use HasUlids, HasFactory, SoftDeletes, Notifiable;

    protected $table = 'g_approvals';

    protected $fillable = [
        'g_module_id',
        'g_company_id',
    ];

    public $label = [
        'module.description' => 'Module'
    ];

    public function line() {
        return $this->hasMany(ApprovalLine::class, 'g_approval_id', 'id');
    }

    public function param() {
        return $this->hasMany(ApprovalLineParam::class, 'g_approval_id', 'id');
    }

    public function detail() {
        return $this->hasMany(ApprovalLineDetail::class, 'g_approval_id', 'id');
    }

    public function module(){
        return $this->hasOne(Module::class, 'id', 'g_module_id');
    }

    public function company() {
        return $this->hasOne(Company::class, 'id', 'g_company_id');
    }
}
