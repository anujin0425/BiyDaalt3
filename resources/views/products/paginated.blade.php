<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Paginated Products</title>
</head>
<body>
    <h1>Paginated Products</h1>

    <ul>
        @foreach($products as $product)
            <li>
                #{{ $product->id }} - {{ $product->name }} - {{ $product->price_formatted }} - {{ $product->status }}
            </li>
        @endforeach
    </ul>

    {{ $products->links() }}
</body>
</html>
