<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Product extends Model {
    use HasFactory;

    protected $fillable = [
        'user_id','category_id','name','sku',
        'description','price','stock','low_stock_alert','is_active',
    ];
    protected $casts = [
        'price'           => 'decimal:2',
        'stock'           => 'integer',
        'low_stock_alert' => 'integer',
        'is_active'       => 'boolean',
    ];
    protected $appends = ['is_low_stock'];

    public function user() { return $this->belongsTo(User::class); }
    public function category() { return $this->belongsTo(Category::class); }
    public function movements() { return $this->hasMany(StockMovement::class); }

    public function getIsLowStockAttribute(): bool {
        return $this->stock <= $this->low_stock_alert;
    }

    public function applyMovement(string $type, int $quantity, ?string $note, int $userId): StockMovement {
        $before = $this->stock;
        $this->stock = match($type) {
            'in'     => $before + $quantity,
            'out'    => max(0, $before - $quantity),
            'adjust' => $quantity,
        };
        $this->save();
        return $this->movements()->create([
            'user_id'      => $userId,
            'type'         => $type,
            'quantity'     => $quantity,
            'stock_before' => $before,
            'stock_after'  => $this->stock,
            'note'         => $note,
        ]);
    }
}
