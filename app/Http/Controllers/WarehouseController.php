<?php

namespace App\Http\Controllers;

use App\Models\Warehouse;
use Illuminate\Http\Request;

class WarehouseController extends Controller
{
    public function index(Request $request)
    {
        $query = Warehouse::with('images');

        if ($request->has('keyword') && $request->keyword != '') {
            $keyword = $request->keyword;

            $query->where(function($q) use ($keyword) {
                $q->where('name', 'LIKE', "%{$keyword}%")
                  ->orWhere('size', 'LIKE', "%{$keyword}%")
                  ->orWhere('price', 'LIKE', "%{$keyword}%")
                  ->orWhere('location', 'LIKE', "%{$keyword}%");
            });
        }

        $warehouses = $query->paginate(9)->withQueryString(); // paginate + keep keyword

        return view('warehouses.index', compact('warehouses'));
    }

    public function show($id)
    {
        $warehouse = Warehouse::with('images')->findOrFail($id);
        return view('warehouses.show', compact('warehouse'));
    }
}
