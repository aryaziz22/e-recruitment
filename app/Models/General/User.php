<?php

namespace App\Models\General;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Concerns\HasUlids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Contracts\Auth\Access\Authorizable as AuthorizableContract;
use Illuminate\Contracts\Auth\Authenticatable as AuthenticatableContract;
use Illuminate\Contracts\Auth\CanResetPassword as CanResetPasswordContract;
use Illuminate\Auth\Authenticatable;
use Illuminate\Auth\MustVerifyEmail;
use Illuminate\Auth\Passwords\CanResetPassword;
use Illuminate\Foundation\Auth\Access\Authorizable;
use Illuminate\Notifications\Notifiable;
use App\Models\General\Employee;
use App\Models\General\Holding;
use App\Models\General\Company;
use App\Models\General\Branch;
use App\Models\ModelExtend;
use Spatie\Permission\Traits\HasRoles;

class User extends ModelExtend implements AuthenticatableContract, AuthorizableContract, CanResetPasswordContract
{
    use Authenticatable, Authorizable, CanResetPassword, MustVerifyEmail, HasFactory, Notifiable, SoftDeletes;
    use HasRoles;
    /** @use HasFactory<\Database\Factories\UserFactory> */

    protected $table = 'g_users';
    protected $primaryKey = 'id';
    protected $guarded = ['remember_token'];
    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'email',
        'number',
        'password',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
     */
    protected $hidden = [
        'password',
        'remember_token',
        'g_company_id'
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    public $label = [
        'email' => 'Email',
        'password' => 'Password',
        'name' => 'Name',
        'g_company_id' => 'Company',
        'g_branch_id' => 'Branch',
        'g_holding_id' => 'Holding',
        'g_employee_id' => 'Employee',
        'company.name' => 'Company',
        'branch.name' => 'Branch',
        'holding.name' => 'Holding',
        'employee.full_name' => 'Employee',
    ];

    public function role() {
        return $this->hasOneThrough(Role::class, UserHasRole::class, 'g_user_id', 'id', 'id', 'g_role_id');
    }

    public function getIsAdminAttribute() {
        // return $this->hasPermissionTo('superadmin') ? true : null;
        return null;
    }

    public function findUserByID($id) {
        return $this->where('id', $id)->first();
    }

    // public function setPasswordAttribute($value) {
    //     $this->attributes['password'] = bcrypt($value);
    // }

    /**
     * Determine if the model may perform the given permission.
     *
     * @param  string|int|Permission|\BackedEnum  $permission
     * @param  string|null  $guardName
     *
     * @throws PermissionDoesNotExist
     */
    public function hasPermissionTo($permission, $guardName = 'web'): bool
    {
        if ($this->getWildcardClass()) {
            return $this->hasWildcardPermission($permission, $guardName);
        }

        $permission = $this->filterPermission($permission, $guardName);

        return $this->hasDirectPermission($permission) || $this->hasPermissionViaRole($permission);
    }

    // public function hasPermissionTo($permission, $guardName = 'web')
    // {
    //     $exist = $this->permissions
    //         ->filter(function ($p) use ($permission, $guardName) {
    //             return $p->name === $permission && $p->guard_name === $guardName;
    //         })
    //         ->first();
    //     return !empty($exist) ? true : false;
    // }
}
