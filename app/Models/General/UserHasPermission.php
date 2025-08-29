<?php

namespace App\Models\General;

use Illuminate\Database\Eloquent\Concerns\HasUlids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use App\Models\ModelExtend;
use Illuminate\Notifications\Notifiable;

class UserHasPermission extends ModelExtend
{
    use HasFactory, Notifiable;

    protected $table = 'g_user_has_permissions';
    public $timestamps = false;
    protected $primaryKey = ['g_user_id', 'g_permission_id'];
    public $incrementing = false;

    protected $fillable = [
        'g_user_id',
        'g_permission_id',
        'model_type',
    ];
}
