@extends('layout')
@section('content')
@foreach($sales as $sale)
<div class="border p-3 mb-3">
    <p class="font-bold">Sale #{{ $sale->id }}, total {{ $sale->total }}</p>
    @foreach($sale->items as $item)
    <div class="flex gap-2 items-center py-1">
        <span class="flex-1">{{ $item->product->name }} × {{ $item->qty }} (returned {{ $item->returned_qty }})</span>
        @if($item->qty > $item->returned_qty)
        <form method="POST" action="/sale-items/{{ $item->id }}/return">
            @csrf
            <input name="qty" type="number" min="1" max="{{ $item->qty - $item->returned_qty }}" value="1" class="border w-16">
            <button class="border px-2">Return</button>
        </form>
        @endif
    </div>
    @endforeach
</div>
@endforeach
@endsection
