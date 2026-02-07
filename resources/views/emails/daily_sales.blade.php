<h1>Daily Sales Report - {{ now()->toDateString() }}</h1>
<p>Total Orders: {{ $orders->count() }}</p>
<p>Total Revenue: ${{ number_format($orders->sum('total_amount'), 2) }}</p>

<h2>Order Details:</h2>
<ul>
    @foreach($orders as $order)
        <li>Order #{{ $order->id }} - ${{ number_format($order->total_amount, 2) }} ({{ $order->user->name }})</li>
    @endforeach
</ul>
