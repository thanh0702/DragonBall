<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use MongoDB\Laravel\Eloquent\Model;

class InventoryTransaction extends Model
{
    use HasFactory;

    protected $connection = 'mongodb';

    const TYPE_IMPORT = 'import';
    const TYPE_EXPORT = 'export';
    const TYPE_TRANSFER = 'transfer';
    const TYPE_ADJUSTMENT = 'adjustment';
    const TYPE_DAMAGE = 'damage';

    protected $fillable = [
        'warehouse_id',
        'product_id',
        'warehouse_stock_id',
        'type',
        'quantity',
        'reference_number',
        'notes',
        'performed_by',
        'performed_at',
        'from_warehouse_id',
        'to_warehouse_id',
    ];

    protected $casts = [
        'quantity' => 'integer',
        'performed_at' => 'datetime',
    ];

    public function warehouse()
    {
        return $this->belongsTo(Warehouse::class);
    }

    public function fromWarehouse()
    {
        return $this->belongsTo(Warehouse::class, 'from_warehouse_id');
    }

    public function toWarehouse()
    {
        return $this->belongsTo(Warehouse::class, 'to_warehouse_id');
    }

    public function product()
    {
        return $this->belongsTo(Product::class);
    }

    public function stock()
    {
        return $this->belongsTo(WarehouseStock::class, 'warehouse_stock_id');
    }

    public function getTypeNameAttribute()
    {
        $types = [
            self::TYPE_IMPORT => 'Nhập Kho',
            self::TYPE_EXPORT => 'Xuất Kho',
            self::TYPE_TRANSFER => 'Chuyển Kho',
            self::TYPE_ADJUSTMENT => 'Điều Chỉnh',
            self::TYPE_DAMAGE => 'Hư Hỏng',
        ];

        return $types[$this->type] ?? 'Không xác định';
    }
}
