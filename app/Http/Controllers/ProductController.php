<?php
namespace App\Http\Controllers;
use App\Models\{Product, StockMovement};
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ProductController extends Controller
{
    public function index()
    {
        return view('products', [
            'products' => Product::orderBy('name')->get(),
            'movements' => StockMovement::with('product')->latest('id')->take(10)->get(),
        ]);
    }

    // new barcode = new product, existing barcode = receive more stock
    public function store(Request $request)
    {
        $data = $request->validate([
            'barcode' => 'required|string',
            'name' => 'required|string',
            'price' => 'required|numeric|min:0',
            'qty' => 'required|integer|min:0',
        ]);

        DB::transaction(function () use ($data, $request) {
            $product = Product::updateOrCreate(
                ['barcode' => $data['barcode']],
                ['name' => $data['name'], 'price' => $data['price'],
                 'allow_oversell' => $request->boolean('allow_oversell')]
            );
            if ($data['qty'] > 0) $product->move($data['qty'], 'stock_in');
        });

        return back()->with('ok', 'Product saved');
    }
}
