<?php

namespace App\Services\FA\Setting;

use App\Models\FA\SettingAccount;
use Illuminate\Support\Facades\DB;

class SettingAccountService
{
    public function store(array $request): SettingAccount
    {
        DB::beginTransaction();
        try {
            $model = SettingAccount::query()->company()->first();

            if(empty($model)){
                $model = SettingAccount::create($request);
            } else {
                $model->update($request);
            }

            DB::commit();
            return $model;
        } catch (\Exception $e) {
            DB::rollBack();
            throw $e;
        }
    }

}
