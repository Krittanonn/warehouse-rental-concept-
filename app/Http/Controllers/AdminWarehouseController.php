<?php

namespace App\Http\Controllers;

use App\Models\Warehouse;
use App\Models\WarehouseImage;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class AdminWarehouseController extends Controller
{
    public function index()
    {
        $warehouses = Warehouse::with('images')->paginate(10);
        return view('admin.warehouses.index', compact('warehouses'));
    }

    public function create()
    {
        return view('admin.warehouses.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'size' => 'nullable|numeric',
            'price' => 'nullable|numeric',
            'location' => 'nullable|string',
            'contact_line' => 'nullable|string',
            'contact_phone' => 'nullable|string',
            'images.*' => 'nullable|image|max:2048'
        ]);

        $warehouse = Warehouse::create($data);

        if ($request->hasFile('images')) {
            foreach ($request->file('images') as $img) {
                $path = $img->store('warehouses', 'public');
                $warehouse->images()->create(['image_path' => $path]);
            }
        }

        return redirect('/admin')->with('success', 'สร้างโกดังเรียบร้อย');
    }

    public function edit($id)
    {
        $warehouse = Warehouse::with('images')->findOrFail($id);
        return view('admin.warehouses.edit', compact('warehouse'));
    }

    public function update(Request $request, $id)
    {
        $warehouse = Warehouse::findOrFail($id);
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'size' => 'nullable|numeric',
            'price' => 'nullable|numeric',
            'location' => 'nullable|string',
            'contact_line' => 'nullable|string',
            'contact_phone' => 'nullable|string',
            'images.*' => 'nullable|image|max:2048'
        ]);

        $warehouse->update($data);

        if ($request->hasFile('images')) {
            // ลบรูปเก่า
            foreach ($warehouse->images as $img) {
                Storage::disk('public')->delete($img->image_path);
                $img->delete();
            }

            // อัพโหลดรูปใหม่
            foreach ($request->file('images') as $img) {
                $path = $img->store('warehouses', 'public');
                $warehouse->images()->create(['image_path' => $path]);
            }
        }

        return redirect('/admin')->with('success', 'แก้ไขโกดังเรียบร้อย');
    }

    public function destroy($id)
    {
        $warehouse = Warehouse::findOrFail($id);
        foreach ($warehouse->images as $img) {
            Storage::disk('public')->delete($img->image_path);
        }
        $warehouse->delete();
        return redirect('/admin')->with('success', 'ลบโกดังเรียบร้อย');
    }
}
