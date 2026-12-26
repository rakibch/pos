@extends('layout')
@section('content')
<div x-data="productForm()">
    <form method="POST" action="/products" class="grid grid-cols-2 gap-2 mb-6">
        @csrf
        <input name="barcode" x-model="barcode" x-on:keydown.enter.prevent="lookup()" placeholder="Scan or type barcode" autofocus required class="border p-2">
        <input name="name" x-ref="name" x-model="name" placeholder="Name" required class="border p-2">
        <input name="price" x-model="price" type="number" step="0.01" placeholder="Price" required class="border p-2">
        <input name="qty" x-ref="qty" type="number" min="0" placeholder="Qty to add" required class="border p-2">
        <label><input type="checkbox" name="allow_oversell" value="1" x-model="oversell"> Allow oversell</label>
        <button class="bg-black text-white p-2">Save</button>
    </form>
</div>

<table class="w-full text-left mb-6">
    <tr><th>Barcode</th><th>Name</th><th>Price</th><th>Stock</th></tr>
    @foreach($products as $p)
    <tr class="border-t">
        <td>{{ $p->barcode }}</td><td>{{ $p->name }}</td><td>{{ $p->price }}</td>
        <td class="{{ $p->stock < 0 ? 'text-red-600 font-bold' : '' }}">{{ $p->stock }}</td>
    </tr>
    @endforeach
</table>

<h2 class="font-bold">Last stock movements</h2>
@foreach($movements as $m)
    <p>{{ $m->product->name }}: {{ $m->type }} ({{ $m->qty }})</p>
@endforeach

<script>
function productForm() {
    return {
        products: @json($products),
        barcode: '', name: '', price: '', oversell: false,
        lookup() {
            const p = this.products.find(p => p.barcode === this.barcode.trim());
            if (!p) return this.$refs.name.focus();
            this.name = p.name;
            this.price = p.price;
            this.oversell = !!p.allow_oversell;
            this.$refs.qty.focus();
        },
    };
}
</script>
@endsection
