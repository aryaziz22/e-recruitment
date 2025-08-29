<?php

namespace App\Http\Controllers\Utils;

use App\Models\General\Module;
use App\Models\General\NumberSequence;
use App\Models\General\ItemRunningNumber;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class ItemRunningNumberUtil
{
    public static function generateNumber($code) : string {
         DB::beginTransaction();

        try {

            $record = DB::table('g_item_running_numbers')
                ->where('code', $code)
                ->lockForUpdate()
                ->first();

            if (!$record) {
                DB::table('g_item_running_numbers')->insert([
                    'id' => Str::ulid(),
                    'code' => $code,
                    'last_number' => 1,
                    'created_at' => now(),
                    'updated_at' => now()
                ]);
                $number = 1;
            } else {
                $number = $record->last_number + 1;
                DB::table('g_item_running_numbers')
                    ->where('id', $record->id)
                    ->update([
                        'last_number' => $number,
                        'updated_at' => now()
                    ]);
            }

            DB::commit();

            return $code . '-' . str_pad($number, 6, '0', STR_PAD_LEFT);

        } catch (\Exception $e) {
            DB::rollBack();
            throw $e;
        }
    }
}
