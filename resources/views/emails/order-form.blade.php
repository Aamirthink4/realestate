<h2>New Buy Now Order</h2>

<p><strong>Product:</strong> {{ $order->product->name ?? 'N/A' }}</p>
<p><strong>Name:</strong> {{ $order->name }}</p>
<p><strong>Email:</strong> {{ $order->email }}</p>
<p><strong>Phone:</strong> {{ $order->phone }}</p>
<p><strong>Address:</strong> {{ $order->address }}</p>
<p><strong>Pin Code:</strong> {{ $order->pincode }}</p>
<p><strong>Status:</strong> {{ ucfirst($order->status) }}</p>

<hr>
<p>Order received from <strong>Nectar Pure</strong></p>
