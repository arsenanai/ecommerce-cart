<h1>{{ __('Low Stock Alert') }}</h1>
<p>{{ __('The product :name is running low on stock.', ['name' => $product->name]) }}</p>
<p>{{ __('Current Quantity') }}: {{ $product->stock_quantity }}</p>
