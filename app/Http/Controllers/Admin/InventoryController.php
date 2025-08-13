<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreInventoryRequest;
use App\Http\Requests\UpdateInventoryRequest;
use App\Imports\InventoryImport;
use App\Models\Inventory;
use App\DataTables\InventoriesDataTable;
use Illuminate\Http\Request;
use Maatwebsite\Excel\Facades\Excel;

class InventoryController extends Controller
{
    public function index(InventoriesDataTable $dataTable)
    {
        return $dataTable->render('dashboard.admin.inventories.index');
    }

    public function create()
    {
        return view('dashboard.admin.inventories.create');
    }

    public function store(StoreInventoryRequest $request)
    {
        Inventory::create($request->validated());

        return redirect()->route('admin.inventories.index')
            ->with('success', 'created successfully.');
    }

    public function edit(Inventory $inventory)
    {
        return view('dashboard.admin.inventories.edit', compact('inventory'));
    }

    public function update(UpdateInventoryRequest $request, Inventory $inventory)
    {
        $inventory->update($request->validated());

        return redirect()->route('admin.inventories.index')
            ->with('success', 'updated successfully.');
    }

    public function destroy(Inventory $inventory)
    {
        $inventory->delete();

        return response()->json(['status' => true, 'message' => 'Deleted successfully']);
    }

    //importExcel
    public function importExcel()
    {
        return view('dashboard.admin.inventories.import');
    }

    public function storeExcel(Request $request)
    {
        $request->validate([
            'file' => 'required|file|mimes:xlsx,csv,xls|max:20480', // حتى 20MB
        ], [
            'file.required' => 'الرجاء اختيار ملف إكسل.',
            'file.mimes' => 'الملف يجب أن يكون xlsx أو xls أو csv.',
        ]);

        try {
            $import = new InventoryImport();
            Excel::import($import, $request->file('file'));
            $failures = method_exists($import, 'failures') ? $import->failures() : collect();
            // رجّع ملخص بعد الاستيراد
            return redirect()->route('admin.inventories.index')
                ->with('success', "تم: مضاف {$import->created}, محدّث {$import->updated}, متخطّى {$import->skipped}")
                ->with('failures', $failures);
        } catch (\Throwable $e) {
            return back()->withErrors(['file' => 'فشل الاستيراد: ' . $e->getMessage()]);
        }
    }
}
