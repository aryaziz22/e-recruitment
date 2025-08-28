<?php

namespace App\DataProvider\FA\Setting;

use App\Models\FA\ConsolidationAccount;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use Yajra\DataTables\DataTables;
use Illuminate\Support\Facades\DB;

class ConsolidationAccountDP
{
    public function route_web() {
        Route::group(['prefix' => 'dp/fa/setting/consolidation-account', 'middleware' => 'auth'], function () {
            Route::get('jstree', [ConsolidationAccountDP::class, 'jstree']);
            Route::get('account-company', [ConsolidationAccountDP::class, 'accountCompany']);
        });
    }

    public function jstree(){

        $data = DB::select('
            SELECT DISTINCT xx.* FROM ( 
                    SELECT zz.parent_id, zz.code, zz.name, zz.g_company_id, zz.is_summary
                    FROM
                        fa_accounts ZZ
                        JOIN (
                        SELECT
                            AA.ANCESTOR,
                            BB.CURRENTLVL 
                        FROM
                            fa_account_closures AA
                            JOIN ( SELECT Z.DESCENDANT, MAX ( LENGTH ) AS CURRENTLVL FROM fa_account_closures Z GROUP BY Z.DESCENDANT ) BB ON BB.DESCENDANT = AA.ANCESTOR
                            JOIN fa_accounts D ON D.code = AA.ANCESTOR 
                            AND D.g_company_id = AA.g_company_id 
                        GROUP BY
                            AA.ANCESTOR,
                        BB.CURRENTLVL 
                        ) YY ON YY.ANCESTOR = ZZ.code
                        WHERE ZZ.g_company_id IS NULL
                        ORDER BY code
                    ) xx 
                    ORDER BY xx.code ASC
            ');

            $response = [];
            foreach ($data as $item) {
                $new = [
                    'id' => $item->code,
                    'parent' => $item->parent_id == null ? '#' : $item->parent_id,
                    'text' => $item->name,
                    'is_summary' => $item->is_summary,
                ];
                $response[] = $new;
            }

        return json_encode($response);
    }

    public function accountCompany(Request $request){

        $data = DB::select('
            SELECT DISTINCT xx.* FROM ( 
                    SELECT zz.parent_id, zz.code, zz.name, zz.g_company_id, zz.is_summary
                    FROM
                        fa_accounts ZZ
                        JOIN (
                        SELECT
                            AA.ANCESTOR,
                            BB.CURRENTLVL 
                        FROM
                            fa_account_closures AA
                            JOIN ( SELECT Z.DESCENDANT, MAX ( LENGTH ) AS CURRENTLVL FROM fa_account_closures Z WHERE Z.g_company_id = \'' . $request->g_company_id . '\'  GROUP BY Z.DESCENDANT ) BB ON BB.DESCENDANT = AA.ANCESTOR
                            JOIN fa_accounts D ON D.code = AA.ANCESTOR 
                            AND D.g_company_id = AA.g_company_id 
                        GROUP BY
                            AA.ANCESTOR,
                        BB.CURRENTLVL 
                        ) YY ON YY.ANCESTOR = ZZ.code
                        WHERE ZZ.g_company_id IS NOT NULL
                        ORDER BY code
                    ) xx 
                    ORDER BY xx.code ASC
            ');

        $datatables = DataTables::of($data);
        return $datatables->make(true);
    }
}
