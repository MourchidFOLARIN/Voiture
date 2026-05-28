<?php

namespace App\Http\Controllers;

use App\Models\Car;
use App\Models\Order;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;

class CartController extends Controller
{
    public function index()
    {
        $cart = session()->get('cart', []);
        return view('cart.index', compact('cart'));
    }

    public function add(Request $request, $id)
    {
        $car = Car::findOrFail($id);
        
        $cart = [
            'id' => $car->id,
            'brand' => $car->brand->name,
            'model' => $car->model,
            'price' => $car->active_price,
            'image' => $car->main_image,
            'financing' => 'comptant', // default
            'warranty' => 'standard', // default
            'warranty_price' => 0.00
        ];
        
        session()->put('cart', $cart);
        
        return redirect()->route('cart.index')->with('success', 'Véhicule ajouté à votre sélection de réservation.');
    }

    public function remove()
    {
        session()->forget('cart');
        return redirect()->route('cart.index')->with('success', 'Sélection retirée.');
    }

    public function updateOptions(Request $request)
    {
        $cart = session()->get('cart', []);
        if (empty($cart)) {
            return redirect()->route('cart.index');
        }
        
        $cart['financing'] = $request->input('financing_option', 'comptant');
        $cart['warranty'] = $request->input('warranty_option', 'standard');
        $cart['warranty_price'] = ($cart['warranty'] === 'extension') ? 490.00 : 0.00;
        
        session()->put('cart', $cart);
        
        return response()->json([
            'success' => true,
            'total' => number_format($cart['price'] + $cart['warranty_price'], 2, ',', ' ') . ' €'
        ]);
    }

    public function checkout()
    {
        $cart = session()->get('cart', []);
        if (empty($cart)) {
            return redirect()->route('catalogue.index')->with('error', 'Votre panier est vide.');
        }
        
        if (!Auth::check()) {
            return redirect()->route('login')->with('info', 'Veuillez vous connecter pour finaliser votre commande.');
        }
        
        return view('cart.checkout', compact('cart'));
    }

    public function placeOrder(Request $request)
    {
        $cart = session()->get('cart', []);
        if (empty($cart)) {
            return redirect()->route('catalogue.index');
        }
        
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'phone' => 'required|string|max:20',
            'address' => 'required|string',
        ]);
        
        $car = Car::findOrFail($cart['id']);
        if ($car->stock_count <= 0) {
            session()->forget('cart');
            return redirect()->route('catalogue.index')->with('error', 'Désolé, ce véhicule n\'est plus disponible.');
        }
        
        $totalPrice = $cart['price'] + $cart['warranty_price'];
        $orderNumber = 'VSP-' . strtoupper(Str::random(8));
        
        $order = Order::create([
            'user_id' => Auth::id(),
            'car_id' => $car->id,
            'order_number' => $orderNumber,
            'total_price' => $totalPrice,
            'status' => 'pending',
            'financing_option' => $cart['financing'],
            'warranty_option' => $cart['warranty'],
            'delivery_date' => now()->addDays(14), // mock delivery in 14 days
            'name' => $request->name,
            'email' => $request->email,
            'phone' => $request->phone,
            'address' => $request->address,
            'payment_method' => 'virement',
        ]);
        
        // Decrement stock
        $car->decrement('stock_count');
        
        // Clear cart
        session()->forget('cart');
        
        return redirect()->route('cart.success', $order->id);
    }

    public function success($id)
    {
        $order = Order::with('car.brand')->where('user_id', Auth::id())->findOrFail($id);
        return view('cart.success', compact('order'));
    }
}
