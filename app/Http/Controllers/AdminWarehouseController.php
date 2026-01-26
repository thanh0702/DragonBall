<?php

namespace App\Http\Controllers;

use App\Models\Warehouse;
use Illuminate\Http\Request;

class AdminWarehouseController extends Controller
{
    public function __construct()
    {
        // Removed admin middleware to allow staff (admins and employees) access
    }

    public function index()
    {
        $warehouses = Warehouse::with('stocks')->paginate(10);
        return view('admin.inventory.warehouses.index', compact('warehouses'));
    }

    public function create()
    {
        return view('admin.inventory.warehouses.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'code' => 'required|string|max:50|unique:warehouses,code',
            'location' => 'required|string|max:255',
            'address' => 'required|string',
            'phone' => 'required|string|max:20',
            'manager_name' => 'required|string|max:255',
            'capacity' => 'required|integer|min:0',
            'description' => 'nullable|string',
            'status' => 'nullable|boolean',
        ]);

        $validated['status'] = $validated['status'] ?? true;

        Warehouse::create($validated);

        return redirect()->route('admin.warehouses.index')
            ->with('success', 'Kho hàng được tạo thành công!');
    }

    public function edit(Warehouse $warehouse)
    {
        return view('admin.inventory.warehouses.edit', compact('warehouse'));
    }

    public function update(Request $request, Warehouse $warehouse)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'code' => 'required|string|max:50|unique:warehouses,code,' . $warehouse->id,
            'location' => 'required|string|max:255',
            'address' => 'required|string',
            'phone' => 'required|string|max:20',
            'manager_name' => 'required|string|max:255',
            'capacity' => 'required|integer|min:0',
            'description' => 'nullable|string',
            'status' => 'nullable|boolean',
        ]);

        $warehouse->update($validated);

        return redirect()->route('admin.warehouses.index')
            ->with('success', 'Kho hàng được cập nhật thành công!');
    }

    public function destroy(Warehouse $warehouse)
    {
        if ($warehouse->stocks()->exists()) {
            return redirect()->back()
                ->with('error', 'Không thể xóa kho hàng có tồn kho!');
        }

        $warehouse->delete();

        return redirect()->route('admin.warehouses.index')
            ->with('success', 'Kho hàng được xóa thành công!');
    }
}
