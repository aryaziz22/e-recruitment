<?php

namespace App\Models\General;

// use Illuminate\Contracts\Auth\MustVerifyEmail;

use Illuminate\Database\Eloquent\Concerns\HasUlids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Notifications\Notifiable;
use Spatie\Permission\Exceptions\GuardDoesNotMatch;
use Spatie\Permission\Models\Role as SpatieRole;

class Role extends SpatieRole
{
    use HasFactory, Notifiable, HasUlids, SoftDeletes;

    protected $table = 'g_roles';
    protected $primaryKey = 'id';

    protected $fillable = [
        'code',
        'name',
        'description',
        'g_company_id',
        'guard_name'
    ];

    public $label = [
        'name' => 'Name',
        'description' => 'Description',
        'code' => 'Code'
    ];

    public function label($key) {
        return $this->label[$key] ?? $key;
    }

    public function company() {
        return $this->hasOne(Company::class, 'id', 'g_company_id');
    }

    public function userCreated() {
        return $this->hasOne(User::class, 'id', 'created_by');
    }

    public function userUpdated() {
        return $this->hasOne(User::class, 'id', 'updated_by');
    }

    public function scopeCompany($q) {
        return $q->where('g_company_id', auth()->user()->g_company_id);
    }

    public function scopeBranch($q){
        return $q->where('g_branch_id', auth()->user()->g_branch_id);
    }

    public function findDataByID($id){
        return $this->where('id', $id)->first();
    }

    public function findDataByCode($code){
        return $this->where('code', $code)->first();
    }

    /**
     * Determine if the role may perform the given permission.
     *
     * @param  string|int|\Spatie\Permission\Contracts\Permission|\BackedEnum  $permission
     *
     * @throws PermissionDoesNotExist|GuardDoesNotMatch
     */
    public function hasPermissionTo($permission, ?string $guardName = 'web'): bool
    {
        if ($this->getWildcardClass()) {
            return $this->hasWildcardPermission($permission, $guardName);
        }

        $permission = $this->filterPermission($permission, $guardName);

        if (! $this->getGuardNames()->contains($permission->guard_name)) {
            throw GuardDoesNotMatch::create($permission->guard_name, $guardName ? collect([$guardName]) : $this->getGuardNames());
        }

        return $this->loadMissing('permissions')->permissions
            ->contains($permission->getKeyName(), $permission->getKey());
    }
}
