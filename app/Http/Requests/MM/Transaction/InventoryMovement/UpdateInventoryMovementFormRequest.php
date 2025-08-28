<?php

namespace App\Http\Requests\MM\Transaction\InventoryMovement;

use App\Http\Requests\BaseFormRequest;

class UpdateInventoryMovementFormRequest extends BaseFormRequest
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
            'type' => 'required',
            'warehouse_from' => 'required',
            'warehouse_to' => 'nullable',
            'description' => 'nullable',
            'doc_status' => 'nullable',
            'updated_by' => 'nullable',
            'inventoryMovementLine.*.line_no' => 'nullable',
            'inventoryMovementLine.*.type' => 'nullable',
            'inventoryMovementLine.*.mm_material_item_id' => 'required',
            'inventoryMovementLine.*.move_qty' => 'nullable',
            'inventoryMovementLine.*.mm_uom_id' => 'nullable',
            'inventoryMovementLine.*.current_qty' => 'nullable',
            'inventoryMovementLine.*.qty_left' => 'nullable',
            'inventoryMovementLine.*.storage_from' => 'required',
            'inventoryMovementLine.*.storage_to' => 'required',
            'inventoryMovementLine.*.description' => 'nullable',
        ];
    }
}
