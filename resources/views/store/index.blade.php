<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tienda Tecsup</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body {
            font-family: 'Segoe UI', sans-serif;
            background-color: #FFF8E1;
            color: #333;
            padding: 40px;
        }
        h1 {
            text-align: center;
            color: #FBC02D;
            margin-bottom: 30px;
            font-size: 2.5rem;
        }
        .products {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(280px, 1fr));
            gap: 25px;
            max-width: 1000px;
            margin: 0 auto;
        }
        .product-card {
            background: white;
            border-radius: 16px;
            padding: 25px;
            box-shadow: 0 4px 15px rgba(251, 192, 45, 0.15);
            text-align: center;
            transition: transform 0.2s;
        }
        .product-card:hover {
            transform: translateY(-5px);
        }
        .product-name {
            font-size: 1.3rem;
            font-weight: 600;
            margin-bottom: 10px;
            color: #555;
        }
        .product-price {
            font-size: 1.5rem;
            color: #FBC02D;
            font-weight: bold;
            margin-bottom: 20px;
        }
        .btn-buy {
            display: inline-block;
            background-color: #FBC02D;
            color: white;
            text-decoration: none;
            padding: 12px 30px;
            border-radius: 25px;
            font-weight: 600;
            transition: background 0.3s;
        }
        .btn-buy:hover {
            background-color: #F9A825;
        }
        .alert {
            max-width: 800px;
            margin: 0 auto 20px;
            padding: 15px;
            border-radius: 10px;
            text-align: center;
        }
        .alert-success {
            background-color: #C8E6C9;
            color: #2E7D32;
        }
    </style>
</head>
<body>
    <h1>Tienda Tecsup</h1>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <div class="products">
        @foreach($products as $product)
            <div class="product-card">
                <div class="product-name">{{ $product->name }}</div>
                <div class="product-price">S/ {{ number_format($product->price, 2) }}</div>
                <a href="{{ url('/checkout/' . $product->id) }}" class="btn-buy">Comprar</a>
            </div>
        @endforeach
    </div>
</body>
</html>