<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Low Stock Notification</title>
</head>
<body>
    <h2>Low Stock Alert</h2>
    <p>Hello Admin,</p>
    <p>The following product is running low on stock:</p>
    <ul>
        <li><strong>Product:</strong> {{ $product->name }}</li>
        <li><strong>Current Stock:</strong> {{ $product->stock_quantity }}</li>
        <li><strong>Price:</strong> ${{ number_format($product->price, 2) }}</li>
    </ul>
    <p>Please consider restocking this item soon.</p>
</body>
</html>

