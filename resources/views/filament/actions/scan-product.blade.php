<div class="space-y-4">
    <p><strong>Product:</strong> {{ $product->name }}</p>
    <p><strong>Category:</strong> {{ $product->category->name }}</p>
    <p><strong>Price:</strong> Rp{{ number_format($product->price, 0, ',', '.') }}</p>

    @if ($product->image)
        <img src="{{ asset('storage/' . $product->image) }}" alt="Product Image" class="w-32 h-32 rounded">
    @endif

    @if ($product->code)
        <img src="{{ asset('storage/barcodes/' . $product->code . '.png') }}" alt="Barcode" class="w-40 mt-2">
    @endif
</div>
