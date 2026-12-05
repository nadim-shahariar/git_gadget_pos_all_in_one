<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $link->title }} — {{ $business->name }}</title>
    <link rel="stylesheet" href="{{ asset('css/vendor.css') }}">
    <style>
        body{font-family:-apple-system,Segoe UI,Roboto,sans-serif;background:#f5f7fa;margin:0;padding:24px;color:#1f2937}
        .wrap{max-width:900px;margin:0 auto}
        h1{margin:0 0 4px;font-size:22px}
        .sub{color:#6b7280;margin-bottom:18px}
        table{width:100%;border-collapse:collapse;background:#fff;border-radius:10px;overflow:hidden;box-shadow:0 2px 10px rgba(0,0,0,.06)}
        th,td{padding:10px 14px;text-align:left;border-bottom:1px solid #eef1f5;font-size:14px}
        th{background:#f9fafb;font-size:12px;text-transform:uppercase;letter-spacing:.04em;color:#6b7280}
        .price{font-weight:600}
        .out{color:#b91c1c;font-size:12px}
        .in{color:#047857;font-size:12px}
    </style>
</head>
<body>
<div class="wrap">
    <h1>{{ $link->title }}</h1>
    <div class="sub">{{ $business->name }} · {{ $products->count() }} items</div>
    <table>
        <thead><tr><th>Product</th><th>SKU</th><th>Price</th><th>Availability</th></tr></thead>
        <tbody>
        @foreach($products as $product)
            <tr>
                <td>{{ $product->name }}</td>
                <td><small>{{ $product->sku }}</small></td>
                <td class="price">{{ number_format($product->price, 2) }}</td>
                <td>
                    @if($product->stock > 0)
                        <span class="in">In stock</span>
                    @else
                        <span class="out">Out of stock</span>
                    @endif
                </td>
            </tr>
        @endforeach
        </tbody>
    </table>
</div>
</body>
</html>
