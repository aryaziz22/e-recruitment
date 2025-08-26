<?php

namespace App\Http\Controllers\Utils;

use App\Models\General\Module;
use App\Models\General\NumberSequence;
use App\Models\General\RunningNumber;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class RunningNumberUtil
{
    public static function runningNumber($module, $model, $column) : string {
        $module = Module::where('name', $module)->first();

        if(empty($module)){
            abort(400, 'Module '.$module.' belum ada.');
        }

        $formatNumber = (new RunningNumber())->findByModule($module->id);

        if(empty($formatNumber)){
            abort(403, 'Running number untuk '.$module->description.' belum disetting.');
        }

        $code = $formatNumber->format_number;
        $digit = (new static)->between('[$rn:', ']', $code);

        $code = str_replace('[$unit]', auth()->user()->g_branch_id, $code);
        $code = str_replace('[$date]', date("d"), $code);
        $code = str_replace('[$month]', date("m"), $code);
        $code = str_replace('[$year]', date("Y"), $code);
        $rn = $code;
        $rnformat = '[$rn:' . $digit . ']';
        $rnposition = strpos($code, $rnformat);
        $code = str_replace($rnformat, '%', $code);

        $lastNumber = $model->where($column, 'like', $code)
            ->where('g_company_id', auth()->user()->g_company_id)
            ->selectRaw("max(CASE WHEN TRIM(TRANSLATE(substr($column," . ($rnposition + 1) . ", " . strlen($digit) . "), ' 0123456789', ' ')) is null then cast(substr($column," . ($rnposition + 1) . ", " . strlen($digit) . ") as integer) else 0 end) as lastnumber")
            ->first();

        $lastNumber = (!empty($lastNumber) ? $lastNumber->lastnumber : 0) + 1;

        $lastNumber = str_pad($lastNumber, strlen($digit), '0', STR_PAD_LEFT);

        //	Get Sequence Number From Table
		$rn_new = self::get_seq_number(auth()->user()->g_company_id, $module->id, date("Ymd"), 'YEAR', auth()->user()->id,'');

		$rn_new = str_pad($rn_new, strlen($digit), '0', STR_PAD_LEFT);
		if ($rn_new > $lastNumber)
			$lastNumber = $rn_new;

        $rn = str_replace('[$rn:' . $digit . ']', $lastNumber, $rn);

        return $rn;
    }

    //	Function Get Sequence Number From Table
	private static function get_seq_number($p_company_id, $p_module_id, $p_periode, $p_cycle, $p_user_id, $p_param1) {
        $periode = $p_cycle == 'YEAR' ? substr($p_periode, 0, 4) : ($p_cycle == 'MONTH' ? substr($p_periode, 0,6) : $p_periode);
		$rn_new = 99999999;
        try {
            $rn_new = DB::transaction(function () use ($p_company_id, $p_module_id, $periode, $rn_new, $p_user_id, $p_param1) {
                $seq = NumberSequence::selectRaw('(seq_number + 1) as seq_number')
                    ->where([
                        'g_module_id' => $p_module_id,
                        'periode' => $periode,
                        'g_company_id' => $p_company_id,
                    ])
                    ->whereRaw("COALESCE(param1, 'XXX') = COALESCE('".$p_param1."', COALESCE(PARAM1, 'XXX'))")
                    ->lockForUpdate()
                    ->first();

                if(empty($seq)){
                    $rn_new = 1;
                } else {
                    $rn_new = $seq->seq_number;
                }

                if($rn_new == 1){
                    $sequence = NumberSequence::create([
                        'g_module_id' => $p_module_id,
                        'g_company_id' => $p_company_id,
                        'periode' => $periode,
                        'seq_number' => $rn_new,
                        'is_active' => 1,
                        'created_by' => $p_user_id,
                        'created_at' => date('Y-m-d H:i:s'),
                        'param1' => $p_param1
                    ]);
                } else {
                    NumberSequence::where([
                        'g_module_id' => $p_module_id,
                        'periode' => $periode,
                        'g_company_id' => $p_company_id,
                    ])
                    ->whereRaw("COALESCE(param1, 'XXX') = COALESCE('".$p_param1."', COALESCE(PARAM1, 'XXX'))")
                    ->update(['seq_number' => $rn_new]);
                }

                DB::commit();
                return $rn_new;
            });
            return $rn_new;
        } catch (\Exception $e) {
            throw $e;
        }
	}

    public function between($start, $end, $inthat)
    {
        return $this->before($end, $this->after($start, $inthat));
    }
    function before($start, $inthat)
    {
        return substr($inthat, 0, strpos($inthat, $start));
    }

    function after($start, $inthat)
    {
        if (!is_bool(strpos($inthat, $start)))
            return substr($inthat, strpos($inthat, $start) + strlen($start));
    }
}
