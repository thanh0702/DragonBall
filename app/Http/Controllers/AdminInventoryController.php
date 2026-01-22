<?php

namespace App\Http\Controllers;

use App\Models\Warehouse;
use App\Models\WarehouseStock;
use App\Models\Product;
use App\Models\InventoryTransaction;
use Illuminate\Http\Request;
use Carbon\Carbon;

class AdminInventoryController extends Controller
{
    public function __construct()
    {
        $this->middleware('admin');
    }

    // Dashboard
    public function index()
    {
        $warehouses = Warehouse::count();
        $totalStock = WarehouseStock::sum('quantity');
        $lowStockCount = WarehouseStock::where('quantity', '<=', 'reorder_level')->count();
        $outOfStockCount = WarehouseStock::where('quantity', '<=', 0)->count();

        $recentTransactions = InventoryTransaction::orderBy('created_at', 'desc')->take(10)->get();
        $lowStockProducts = WarehouseStock::where('quantity', '<=', 'reorder_level')
            ->with('product', 'warehouse')
            ->take(10)
            ->get();

        return view('admin.inventory.index', compact(
            'warehouses',
            'totalStock',
            'lowStockCount',
            'outOfStockCount',
            'recentTransactions',
            'lowStockProducts'
        ));
    }

    // Quản lý Tồn Kho
    public function stockIndex(Request $request)
    {
        $query = WarehouseStock::with('product', 'warehouse');

        if ($request->has('warehouse_id') && $request->warehouse_id) {
            $query->where('warehouse_id', $request->warehouse_id);
        }

        if ($request->has('product_id') && $request->product_id) {
            $query->where('product_id', $request->product_id);
        }

        if ($request->has('status') && $request->status) {
            if ($request->status === 'low') {
                $query->where('quantity', '<=', 'reorder_level');
            } elseif ($request->status === 'out') {
                $query->where('quantity', '<=', 0);
            }
        }

        $stocks = $query->paginate(15);
        $warehouses = Warehouse::all();
        $products = Product::all();

        return view('admin.inventory.stock.index', compact('stocks', 'warehouses', 'products'));
    }

    public function stockDetail(WarehouseStock $stock)
    {
        $transactions = $stock->transactions()->orderBy('created_at', 'desc')->paginate(20);
        return view('admin.inventory.stock.detail', compact('stock', 'transactions'));
    }

    // Nhập Kho
    public function importIndex()
    {
        $warehouses = Warehouse::all();
        $products = Product::all();
        return view('admin.inventory.import', compact('warehouses', 'products'));
    }

    public function importStore(Request $request)
    {
        $validated = $request->validate([
            'warehouse_id' => 'required|exists:warehouses,_id',
            'product_id' => 'required|exists:products,_id',
            'quantity' => 'required|integer|min:1',
            'reference_number' => 'required|string|max:100',
            'notes' => 'nullable|string',
        ]);

        try {
            $warehouse = Warehouse::findOrFail($validated['warehouse_id']);
            $product = Product::findOrFail($validated['product_id']);

            // Cập nhật hoặc tạo stock
            $stock = WarehouseStock::firstOrCreate(
                [
                    'warehouse_id' => $validated['warehouse_id'],
                    'product_id' => $validated['product_id'],
                ],
                [
                    'quantity' => 0,
                    'reorder_level' => 10,
                ]
            );

            $stock->increment('quantity', (int)$validated['quantity']);

            // Ghi nhật ký giao dịch
            InventoryTransaction::create([
                'warehouse_id' => $validated['warehouse_id'],
                'product_id' => $validated['product_id'],
                'warehouse_stock_id' => $stock->_id,
                'type' => InventoryTransaction::TYPE_IMPORT,
                'quantity' => $validated['quantity'],
                'reference_number' => $validated['reference_number'],
                'notes' => $validated['notes'],
                'performed_by' => auth()->user()->name,
                'performed_at' => Carbon::now(),
            ]);

            return redirect()->route('admin.inventory.import')
                ->with('success', "Nhập {$validated['quantity']} {$product->name} vào {$warehouse->name} thành công!");
        } catch (\Exception $e) {
            return redirect()->back()
                ->with('error', 'Lỗi: ' . $e->getMessage());
        }
    }

    // Xuất Kho
    public function exportIndex()
    {
        $warehouses = Warehouse::all();
        $products = Product::all();
        $types = [
            InventoryTransaction::TYPE_EXPORT => 'Xuất bán',
            InventoryTransaction::TYPE_DAMAGE => 'Hư hỏng',
            InventoryTransaction::TYPE_ADJUSTMENT => 'Điều chỉnh',
        ];
        return view('admin.inventory.export', compact('warehouses', 'products', 'types'));
    }

    public function exportStore(Request $request)
    {
        $validated = $request->validate([
            'warehouse_id' => 'required|exists:warehouses,_id',
            'product_id' => 'required|exists:products,_id',
            'type' => 'required|in:export,damage,adjustment',
            'quantity' => 'required|integer|min:1',
            'reference_number' => 'nullable|string|max:100',
            'notes' => 'nullable|string',
        ]);

        try {
            $stock = WarehouseStock::where('warehouse_id', $validated['warehouse_id'])
                ->where('product_id', $validated['product_id'])
                ->firstOrFail();

            if ($stock->quantity < $validated['quantity']) {
                return redirect()->back()
                    ->with('error', "Số lượng trong kho không đủ! Tồn kho: {$stock->quantity}");
            }

            $stock->decrement('quantity', (int)$validated['quantity']);

            InventoryTransaction::create([
                'warehouse_id' => $validated['warehouse_id'],
                'product_id' => $validated['product_id'],
                'warehouse_stock_id' => $stock->_id,
                'type' => $validated['type'],
                'quantity' => $validated['quantity'],
                'reference_number' => $validated['reference_number'] ?? 'N/A',
                'notes' => $validated['notes'],
                'performed_by' => auth()->user()->name,
                'performed_at' => Carbon::now(),
            ]);

            return redirect()->route('admin.inventory.export')
                ->with('success', "Xuất {$validated['quantity']} sản phẩm thành công!");
        } catch (\Exception $e) {
            return redirect()->back()
                ->with('error', 'Lỗi: ' . $e->getMessage());
        }
    }

    // Chuyển Kho
    public function transferIndex()
    {
        $warehouses = Warehouse::all();
        $products = Product::all();
        return view('admin.inventory.transfer', compact('warehouses', 'products'));
    }

    public function transferStore(Request $request)
    {
        $validated = $request->validate([
            'from_warehouse_id' => 'required|exists:warehouses,_id',
            'to_warehouse_id' => 'required|exists:warehouses,_id|different:from_warehouse_id',
            'product_id' => 'required|exists:products,_id',
            'quantity' => 'required|integer|min:1',
            'notes' => 'nullable|string',
        ]);

        try {
            $fromStock = WarehouseStock::where('warehouse_id', $validated['from_warehouse_id'])
                ->where('product_id', $validated['product_id'])
                ->firstOrFail();

            if ($fromStock->quantity < $validated['quantity']) {
                return redirect()->back()
                    ->with('error', "Số lượng trong kho nguồn không đủ!");
            }

            // Giảm stock kho nguồn
            $fromStock->decrement('quantity', (int)$validated['quantity']);

            // Tăng stock kho đích
            $toStock = WarehouseStock::firstOrCreate(
                [
                    'warehouse_id' => $validated['to_warehouse_id'],
                    'product_id' => $validated['product_id'],
                ],
                ['quantity' => 0, 'reorder_level' => 10]
            );
            $toStock->increment('quantity', (int)$validated['quantity']);

            // Ghi nhật ký giao dịch
            InventoryTransaction::create([
                'warehouse_id' => $validated['from_warehouse_id'],
                'product_id' => $validated['product_id'],
                'warehouse_stock_id' => $fromStock->_id,
                'type' => InventoryTransaction::TYPE_TRANSFER,
                'quantity' => $validated['quantity'],
                'from_warehouse_id' => $validated['from_warehouse_id'],
                'to_warehouse_id' => $validated['to_warehouse_id'],
                'reference_number' => 'TRANSFER-' . time(),
                'notes' => $validated['notes'],
                'performed_by' => auth()->user()->name,
                'performed_at' => Carbon::now(),
            ]);

            return redirect()->route('admin.inventory.transfer')
                ->with('success', "Chuyển {$validated['quantity']} sản phẩm thành công!");
        } catch (\Exception $e) {
            return redirect()->back()
                ->with('error', 'Lỗi: ' . $e->getMessage());
        }
    }

    // Báo Cáo
    public function reports(Request $request)
    {
        $startDate = $request->input('start_date') ? Carbon::parse($request->input('start_date'))->startOfDay() : Carbon::now()->subMonth()->startOfDay();
        $endDate = $request->input('end_date') ? Carbon::parse($request->input('end_date'))->endOfDay() : Carbon::now()->endOfDay();

        $transactions = InventoryTransaction::whereBetween('performed_at', [$startDate, $endDate])
            ->with('product', 'warehouse')
            ->orderBy('performed_at', 'desc')
            ->paginate(20);

        $summary = [
            'total_import' => (int)(InventoryTransaction::where('type', InventoryTransaction::TYPE_IMPORT)
                ->whereBetween('performed_at', [$startDate, $endDate])
                ->sum('quantity') ?? 0),
            'total_export' => (int)(InventoryTransaction::where('type', InventoryTransaction::TYPE_EXPORT)
                ->whereBetween('performed_at', [$startDate, $endDate])
                ->sum('quantity') ?? 0),
            'total_transfer' => (int)(InventoryTransaction::where('type', InventoryTransaction::TYPE_TRANSFER)
                ->whereBetween('performed_at', [$startDate, $endDate])
                ->sum('quantity') ?? 0),
            'total_damage' => (int)(InventoryTransaction::where('type', InventoryTransaction::TYPE_DAMAGE)
                ->whereBetween('performed_at', [$startDate, $endDate])
                ->sum('quantity') ?? 0),
        ];

        return view('admin.inventory.reports', compact('transactions', 'summary', 'startDate', 'endDate'));
    }
}
