<?php

namespace App\Models\FA;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Concerns\HasUlids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Notifications\Notifiable;
use App\Models\FA\SettingAccountLine;
use App\Models\ModelExtend;

class SettingAccount extends ModelExtend
{
    use HasFactory, Notifiable, HasUlids;

    protected $table = 'fa_setting_accounts';
    public $timestamps = false;

    protected $fillable = [
        'account_retain',
        'account_curryear',
        'account_comp',
        'account_movement',
        'cost_center_movement',
        'account_stockinprocess',
        'cost_center_stockinprocess',
        'account_taxdebt',
        'profit_center_taxdebt',
        'account_bankfee',
        'cost_center_bankfee',
        'account_paymentrequest_internal',
        'account_paymentrequest_external',
        'account_billing_internal',
        'account_billing_external',
        'account_grir',
        'account_stockopname',
        'account_materialdispose',
        'g_company_id',
    ];

    public $label = [
        'account_id_retain' => 'Retained Earning Account',
        'account_id_curryear' => 'Current Year Earning Account',
        'account_id_movement' => 'Account Clearing Movement',
        'cost_center_id_movement' => 'Cost Movement',
        'account_id_comp' => 'Earning Comprehensive',
        'account_id_stockinprocess' => 'Account Stock In Process',
        'cost_center_id_stockinprocess' => 'Cost Stock In Process',
        'account_id_taxdebt' => 'Account Tax Debt',
        'profit_center_id_taxdebt' => 'Profit Center',
        'account_id_bankfee' => 'Bank Fee Account',
        'cost_center_id_bankfee' => 'Bank Fee Cost Center',
        'account_id_paymentrequest_internal' => 'Account Payment Request Internal',
        'account_id_paymentrequest_external' => 'Account Payment Request External',
        'account_id_billing_internal' => 'Account Billing Internal',
        'account_id_billing_external' => 'Account Billing External',
        'account_id_grir' => 'Account GR/IR',
        'account_id_stockopname' => 'Account Stock Opname',
        'account_id_materialdispose' => 'Account Material Dispose',
    ];

    public function SettingAccountLine()
    {
        return $this->hasOne(SettingAccountLine::class);
    }

    public function retain(){
        return $this->hasOne(Account::class, 'code', 'account_retain')->company();
    }

    public function curryear(){
        return $this->hasOne(Account::class, 'code', 'account_curryear')->company();
    }

    public function comp(){
        return $this->hasOne(Account::class, 'code', 'account_comp')->company();
    }

    public function movement(){
        return $this->hasOne(Account::class, 'code', 'account_movement')->company();
    }

    public function cost_movement(){
        return $this->hasOne(CostCenter::class, 'code', 'cost_center_movement')->company();
    }

    public function stockinprocess(){
        return $this->hasOne(Account::class, 'code', 'account_stockinprocess')->company();
    }

    public function cost_stockinprocess(){
        return $this->hasOne(CostCenter::class, 'code', 'cost_center_stockinprocess')->company();
    }

    public function taxdebt(){
        return $this->hasOne(Account::class, 'code', 'account_taxdebt')->company();
    }

    public function profit_taxdebt(){
        return $this->hasOne(ProfitCenter::class, 'code', 'profit_center_taxdebt')->company();
    }

    public function bankfee(){
        return $this->hasOne(Account::class, 'code', 'account_bankfee')->company();
    }

    public function cost_bankfee(){
        return $this->hasOne(Account::class, 'code', 'cost_center_bankfee')->company();
    }

    public function paymentrequest_internal(){
        return $this->hasOne(Account::class, 'code', 'account_paymentrequest_internal')->company();
    }

    public function paymentrequest_external(){
        return $this->hasOne(Account::class, 'code', 'account_paymentrequest_external')->company();
    }

    public function billing_internal(){
        return $this->hasOne(Account::class, 'code', 'account_billing_internal')->company();
    }

    public function billing_external(){
        return $this->hasOne(Account::class, 'code', 'account_billing_external')->company();
    }

    public function grir(){
        return $this->hasOne(Account::class, 'code', 'account_grir')->company();
    }

    public function stockopname(){
        return $this->hasOne(Account::class, 'code', 'account_stockopname')->company();
    }

    public function materialdispose(){
        return $this->hasOne(Account::class, 'code', 'account_materialdispose')->company();
    }
}
