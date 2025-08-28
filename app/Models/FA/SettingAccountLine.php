<?php

namespace App\Models\FA;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Concerns\HasUlids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Notifications\Notifiable;
use App\Models\FA\SettingAccount;
use App\Models\ModelExtend;

class SettingAccountLine extends ModelExtend
{
    use HasFactory, Notifiable, HasUlids, SoftDeletes;

    protected $table = 'fa_setting_account_lines';

    protected $fillable = [
        'fa_setting_account_id',
        'name',
        'type',
        'account',
    ];

    public function SettingAccount()
    {
        return $this->hasOne(SettingAccount::class);
    }
}
