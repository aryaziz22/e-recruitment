<?php

namespace App\Models\General;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Concerns\HasUlids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Notifications\Notifiable;
use Illuminate\Database\Eloquent\Relations\HasOne;
use App\Models\General\User;
use App\Models\General\Role;
use App\Models\ModelExtend;

class UserHasRole extends ModelExtend
{
    use HasFactory, Notifiable;

    protected $table = 'g_user_has_roles';
    public $timestamps = false;
    protected $primaryKey = ['g_user_id', 'g_role_id'];
    public $incrementing = false;

    protected $fillable = [
        'code',
        'name',
        'description',
    ];

    public function user()
    {
        return $this->hasOne(User::class);
    }

    public function role()
    {
        return $this->hasOne(Role::class);
    }
}
