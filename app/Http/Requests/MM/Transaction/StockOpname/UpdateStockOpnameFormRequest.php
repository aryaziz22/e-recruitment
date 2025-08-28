<?php

namespace App\Http\Requests\MM\Transaction\StockOpname;

use App\Http\Requests\BaseFormRequest;

class UpdateStockOpnameFormRequest extends BaseFormRequest
{

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'id' => 'required',
            'g_company_id' => 'required',
            'g_branch_id' => 'required',
            'document_no' => 'nullable',
            'document_date' => 'nullable',
            'mm_warehouse_id' => 'required',
            'type' => 'required',
            'description' => 'nullable',
            'doc_status' => 'nullable',
            'updated_by' => 'nullable',
            'stockOpnameLine.*.line_no' => 'required',
            'stockOpnameLine.*.mm_material_item_id' => 'required',
            'stockOpnameLine.*.saldo_stock' => 'nullable',
            'stockOpnameLine.*.satuan' => 'nullable',
            'stockOpnameLine.*.qty_stock' => 'nullable',
            'stockOpnameLine.*.qty_real' => 'required',
            'stockOpnameLine.*.qty_difference' => 'nullable',
            'stockOpnameLine.*.product_price' => 'nullable',
            'stockOpnameLine.*.unit_price' => 'nullable',
            'stockOpnameLine.*.type' => 'nullable',
            'stockOpnameLine.*.mm_storage_id' => 'required',
            'stockOpnameLine.*.description' => 'nullable',
            'stockOpnameLine.*.fa_cost_center_id' => 'nullable',
        ];
    }
}
