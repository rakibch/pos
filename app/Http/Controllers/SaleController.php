<?php
namespace App\Http\Controllers;
use App\Models\{Product, Sale, SaleItem};
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class SaleController extends Controller
{
    public function create()
    {
        return view('pos', ['products' => Product::orderBy('name')->get()]);
    }

    public function index()
    {
        return view('sales', ['sales' => Sale::with('items.product')->latest('id')->get()]);
    }

    public function store(Request $request)
    {
        $request->merge(['items' => json_decode($request->input('items', '[]'), true)]);
        $data = $request->validate([
            'items' => 'required|array|min:1',
            'items.*.id' => 'required|exists:products,id',
            'items.*.qty' => 'required|integer|min:1',
            'items.*.price' => 'required|numeric|min:0',
        ]);

        DB::transaction(function () use ($data) {
            $sale = Sale::create();
            $total = 0;
            foreach ($data['items'] as $item) {
                $product = Product::lockForUpdate()->find($item['id']);
                if (!$product->allow_oversell && $item['qty'] > $product->stock) {
                    throw ValidationException::withMessages([
                        'items' => "Not enough stock for {$product->name}",
                    ]);
                }
                $sale->items()->create([
                    'product_id' => $product->id, 'qty' => $item['qty'], 'price' => $item['price'],
                ]);
                $product->move(-$item['qty'], 'sale');
                $total += $item['qty'] * $item['price'];
            }
            $sale->update(['total' => $total]);
        });

        return back()->with('ok', 'Sale completed');
    }

    public function return(Request $request, SaleItem $item)
    {
        $qty = (int) $request->validate(['qty' => 'required|integer|min:1'])['qty'];

        DB::transaction(function () use ($item, $qty) {
            $item = SaleItem::lockForUpdate()->find($item->id);
            if ($qty > $item->qty - $item->returned_qty) {
                throw ValidationException::withMessages(['qty' => 'Return exceeds sold quantity']);
            }
            $item->increment('returned_qty', $qty);
            $item->product->move($qty, 'return');
        });

        return back()->with('ok', 'Returned to stock, ready to resell');
    }
}
