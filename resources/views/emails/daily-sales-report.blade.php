<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Daily Sales Report</title>
</head>
<body>
    <h2>Daily Sales Report - {{ $date }}</h2>
    <p>Hello Admin,</p>
    <p>Here is the sales report for today:</p>
    
    <table border="1" cellpadding="10" cellspacing="0" style="border-collapse: collapse; width: 100%;">
        <thead>
            <tr>
                <th>Product Name</th>
                <th>Quantity Sold</th>
                <th>Total Revenue</th>
            </tr>
        </thead>
        <tbody>
            @foreach($sales as $sale)
            <tr>
                <td>{{ $sale->product->name }}</td>
                <td>{{ $sale->total_quantity }}</td>
                <td>${{ number_format($sale->total_revenue, 2) }}</td>
            </tr>
            @endforeach
        </tbody>
        <tfoot>
            <tr>
                <td colspan="2" style="text-align: right; font-weight: bold;">Total Revenue:</td>
                <td style="font-weight: bold;">${{ number_format($totalRevenue, 2) }}</td>
            </tr>
        </tfoot>
    </table>
</body>
</html>

