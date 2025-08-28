<?php

namespace App\Models\General\Setting;

use App\Models\General\Module;
use App\Models\General\Role;
use App\Models\General\User;
use App\Models\ModelExtend;
use Illuminate\Database\Eloquent\Concerns\HasUlids;

class ApprovalLog extends ModelExtend
{
    use HasUlids;

    protected $table = 'g_approval_logs';
    public $timestamps = false;
    protected $guarded = [];
    protected $hidden = [];

    protected $rules = [
		'g_user_id' => 'required',
		'time' => 'required',
    ];

    protected $fillable = [
        'g_module_id',
        'g_user_id',
        'g_role_id',
        'g_company_id',
        'apv_level',
        'doc_status',
        'note',
        'doc_id',
        'time'
    ];

    public $label = [
        'id' => '',
        'apv_level' => '',
        'user_id' => '',
        'doc_status' => '',
        'time' => '',
    ];

    public function user(){
        return $this->hasOne(User::class, 'id', 'g_user_id');
    }

    public function role(){
        return $this->hasOne(Role::class, 'id', 'g_role_id');
    }

    public function module(){
        return $this->hasOne(Module::class, 'id', 'g_module_id');
    }
}
