<?php

namespace App\Http\Controllers\Admin;

use App\DataTables\LensTypeDataTable;
use App\Http\Controllers\Controller;
use App\Http\Requests\LensTypeRequest;
use App\Http\Requests\StoreLensTypeRequest;
use App\Http\Requests\UpdateLensTypeRequest;
use App\Models\Inventory;
use App\Models\LensType;
use App\Traits\HasStatusToggle;
use Illuminate\Http\Request;

class LensTypeController extends Controller
{
    use HasStatusToggle;

    public function index(LensTypeDataTable $dataTable)
    {
        return $dataTable->render('dashboard.admin.lens_types.index');
    }

    public function create()
    {
        return view('dashboard.admin.lens_types.create');
    }

    public function store(StoreLensTypeRequest $request)
    {

        LensType::create($request->validated());

        return redirect()->route('admin.lens-types.index')->with('success', 'Lens type created successfully');
    }

    public function edit(LensType $lens_type)
    {
        return view('dashboard.admin.lens_types.edit', compact('lens_type'));
    }

    public function update(StoreLensTypeRequest $request, LensType $lens_type)
    {
        $lens_type->update($request->validated());
        return redirect()->route('admin.lens-types.index')->with('success', 'Lens type updated successfully');
    }

    public function destroy(LensType $lens_type)
    {
        $lens_type->delete();
        return response()->json('success');
    }




}
