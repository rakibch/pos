<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    protected $guarded = [];

    // every stock change goes through here
    public function move(int $qty, string $type): void
    {
        $this->increment('stock', $qty);
        StockMovement::create(['product_id' => $this->id, 'type' => $type, 'qty' => $qty]);
    }
}
