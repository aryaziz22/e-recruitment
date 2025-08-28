<?php

namespace App\Models\General\Setting;

use App\Models\General\Module;
use App\Models\General\Role;
use App\Models\General\User;
use App\Models\ModelExtend;
use Illuminate\Database\Eloquent\Concerns\HasUlids;

class Approver extends ModelExtend
{
    use HasUlids;

    protected $table = 'g_approvers';
    protected $guarded = [];
    protected $hidden = [];

    protected $fillable = [
        'g_module_id',
        'doc_id',
        'g_user_id',
        'g_role_id',
        'apv_level',
        'max_level',
        'g_company_id'
    ];
    
    public $label = [];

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
