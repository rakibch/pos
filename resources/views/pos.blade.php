@extends('layout')
@section('content')
<div x-data="pos()">
    <input x-model="code" x-on:keydown.enter="add()" list="list" autofocus placeholder="Scan barcode, or type and press Enter" class="border p-2 w-full mb-3">
    <datalist id="list">
        @foreach($products as $p) <option value="{{ $p->barcode }}">{{ $p->name }}</option> @endforeach
    </datalist>

    <template x-for="(r, i) in cart" :key="r.id">
        <div class="flex gap-2 items-center border-t py-1">
            <span class="flex-1" x-text="r.name + (r.qty > r.stock ? ' (over stock)' : '')"></span>
            <input type="number" min="1" x-model.number="r.qty" class="border w-16">
            <input type="number" min="0" step="0.01" x-model.number="r.price" class="border w-24">
            <button type="button" x-on:click="cart.splice(i, 1)">✕</button>
        </div>
    </template>

    <p class="text-xl font-bold my-3">Total: <span x-text="total"></span></p>

    <form method="POST" action="/sales">
        @csrf
        <input type="hidden" name="items" :value="JSON.stringify(cart)">
        <button class="bg-black text-white p-2 w-full">Complete sale</button>
    </form>
</div>

<script>
function pos() {
    return {
        products: @json($products),
        cart: [],
        code: '',
        add() {
            const v = this.code.trim().toLowerCase();
            const p = this.products.find(p => p.barcode.toLowerCase() === v || p.name.toLowerCase() === v);
            if (!p) return alert('Product not found');
            const row = this.cart.find(r => r.id === p.id);
            row ? row.qty++ : this.cart.push({ id: p.id, name: p.name, stock: p.stock, price: +p.price, qty: 1 });
            this.code = '';
        },
        get total() {
            return this.cart.reduce((s, r) => s + r.qty * r.price, 0).toFixed(2);
        },
    };
}
</script>
@endsection
