<!DOCTYPE html>
<html>
<head>
    <title>Product Inventory Report</title>
    <style>
        table {
            width: 100%;
            border-collapse: collapse;
        }
        th, td {
            border: 1px solid black;
            padding: 8px;
            text-align: left;
        }
        h3 {
            text-align: center;
        }
    </style>
</head>
<body>
    <h3>Product Inventory Report for #{{ $product->id }}</h3>
    <table>
        <thead>
            <tr>
                <th>Product Name</th>
                <th>Available Stock</th>
            </tr>
        </thead>
        <tbody>
            <tr>
                <td>{{ $product->product_name ?: 'Unknown Name' }}</td>
                <td>{{ $product->available_stock ?? '0' }}</td>
            </tr>
        </tbody>
    </table>
</body>
</html>