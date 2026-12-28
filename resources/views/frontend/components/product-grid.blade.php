@php
    $products = $products ?? [];
    $gridClass = $gridClass ?? 'grid grid-cols-2 gap-3 sm:gap-4 md:grid-cols-3 lg:grid-cols-4';
@endphp
<div class="{{ $gridClass }}">
    @foreach ($products as $product)
        @include('frontend.components.product-card', ['product' => $product])
    @endforeach
</div>
