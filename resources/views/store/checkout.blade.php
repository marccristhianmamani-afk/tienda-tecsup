<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Checkout - {{ $product->name }}</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body {
            font-family: 'Segoe UI', sans-serif;
            background-color: #FFF8E1;
            color: #333;
            padding: 40px;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        .checkout-container {
            background: white;
            border-radius: 20px;
            padding: 40px;
            max-width: 500px;
            width: 100%;
            box-shadow: 0 8px 30px rgba(251, 192, 45, 0.2);
        }
        h2 {
            color: #FBC02D;
            margin-bottom: 10px;
            font-size: 1.8rem;
        }
        .product-info {
            background-color: #FFFDE7;
            padding: 15px;
            border-radius: 12px;
            margin-bottom: 25px;
            border-left: 4px solid #FBC02D;
        }
        .product-info p {
            margin: 5px 0;
        }
        .price {
            font-size: 1.4rem;
            color: #FBC02D;
            font-weight: bold;
        }
        label {
            display: block;
            margin-bottom: 8px;
            font-weight: 500;
            color: #666;
        }
        input[type="text"] {
            width: 100%;
            padding: 12px 15px;
            border: 2px solid #FFE082;
            border-radius: 10px;
            font-size: 1rem;
            margin-bottom: 20px;
            outline: none;
            transition: border-color 0.3s;
        }
        input[type="text"]:focus {
            border-color: #FBC02D;
        }
        .btn-pay {
            width: 100%;
            background-color: #FBC02D;
            color: white;
            border: none;
            padding: 15px;
            border-radius: 12px;
            font-size: 1.1rem;
            font-weight: 600;
            cursor: pointer;
            transition: background 0.3s;
        }
        .btn-pay:hover {
            background-color: #F9A825;
        }
        .error {
            color: #E53935;
            margin-bottom: 15px;
            font-size: 0.9rem;
        }
        .back-link {
            display: block;
            text-align: center;
            margin-top: 20px;
            color: #999;
            text-decoration: none;
        }
        .back-link:hover {
            color: #FBC02D;
        }
    </style>
</head>
<body>
    <div class="checkout-container">
        <h2>Checkout</h2>

        <div class="product-info">
            <p><strong>Producto:</strong> {{ $product->name }}</p>
            <p class="price">S/ {{ number_format($product->price, 2) }}</p>
        </div>

        @if($errors->any())
            <div class="error">{{ $errors->first() }}</div>
        @endif

        <form action="{{ url('/checkout/' . $product->id) }}" method="POST">
            @csrf
            <label for="customer_name">Nombre del cliente:</label>
            <input type="text" id="customer_name" name="customer_name" required placeholder="Ingresa tu nombre completo">

            <button type="submit" class="btn-pay">Pagar con Stripe (modo prueba)</button>
        </form>

        <a href="/" class="back-link">Volver al catalogo</a>
    </div>
</body>
</html>