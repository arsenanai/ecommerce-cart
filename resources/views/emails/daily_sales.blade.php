<h1>{{ __('Daily Sales Report') }} - {{ now()->toDateString() }}</h1>
<p>{{ __('Total Orders') }}: {{ $orders->count() }}</p>
<p>{{ __('Total Revenue') }}: ${{ number_format($orders->sum('total_amount'), 2) }}</p>

<h2>{{ __('Order Details') }}:</h2>
<ul>
    @foreach($orders as $order)
        <li>{{ __('Order') }} #{{ $order->id }} - ${{ number_format($order->total_amount, 2) }} ({{ $order->user->name }})</li>
    @endforeach
</ul>
