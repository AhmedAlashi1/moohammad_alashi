<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Inventory;
use Illuminate\Http\Request;

class InventoryController extends Controller
{
    //list
    public function list(Request $request)
    {
        $search = $request->get('q', '');

        $query = Inventory::select('id', 'description', 'code','purchase_price')
            ->when($search, function ($q) use ($search) {
                $q->where('description', 'like', "%{$search}%")
                    ->orWhere('code', 'like', "%{$search}%");
            })
            ->limit(50) // حد أقصى للنتائج
            ->get();

        return response()->json(
            $query->map(function ($item) {
                return [
                    'id'   => $item->id,
                    'text' => "{$item->description} ({$item->code})",
                    'purchase_price' => $item->purchase_price
                ];
            })
        );
    }
}
