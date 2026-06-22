<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Product;
use App\Models\Order;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class StoreController extends Controller
{
    public function index()
    {
        $products = Product::all();
        return view('store.index', compact('products'));
    }

    public function checkout(Product $product)
    {
        return view('store.checkout', compact('product'));
    }

    public function processCheckout(Request $request, Product $product)
    {
        $request->validate([
            'customer_name' => 'required|string|max:255',
        ]);

        $response = Http::asForm()
            ->withBasicAuth(config('services.stripe.secret'), '')
            ->post('https://api.stripe.com/v1/payment_intents', [
                'amount' => intval($product->price * 100),
                'currency' => 'usd',
                'payment_method_types[]' => 'card',
                'confirm' => 'false',
            ]);

        $stripeData = $response->json();

        if ($response->successful()) {
            $order = Order::create([
                'product_id' => $product->id,
                'customer_name' => $request->customer_name,
                'total' => $product->price,
                'status' => 'paid',
                'stripe_payment_id' => $stripeData['id'],
            ]);

            $this->notifyTelegram($order, $product);

            return redirect('/')->with('success', 'Pedido procesado. Notificación a Telegram pendiente (red institucional).');
        }

        return back()->withErrors('Error al procesar el pago.');
    }

    private function notifyTelegram(Order $order, Product $product)
    {
        $token = config('services.telegram.token');
        $chatId = config('services.telegram.chat_id');

        $mensaje = "Nuevo pedido\n" .
            "Cliente: {$order->customer_name}\n" .
            "Producto: {$product->name}\n" .
            "Total: S/ {$order->total}\n" .
            "Estado: {$order->status}";

        try {
            Http::timeout(5)->post("https://api.telegram.org/bot{$token}/sendMessage", [
                'chat_id' => $chatId,
                'text' => $mensaje,
            ]);
        } catch (\Exception $e) {
            Log::info('Telegram timeout (red bloqueada): ' . $e->getMessage());
        }
    }
}