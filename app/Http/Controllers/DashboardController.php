<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\Message;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        $orders = Order::with('car.brand')
            ->where('user_id', $user->id)
            ->orderBy('created_at', 'desc')
            ->get();
            
        // Fetch direct messages with admin (sender_id or receiver_id is admin/seller)
        // Find admin user first
        $admin = User::where('role', 'admin')->first();
        $messages = [];
        if ($admin) {
            $messages = Message::where(function($q) use ($user, $admin) {
                $q->where('sender_id', $user->id)->where('receiver_id', $admin->id);
            })->orWhere(function($q) use ($user, $admin) {
                $q->where('sender_id', $admin->id)->where('receiver_id', $user->id);
            })
            ->orderBy('created_at', 'asc')
            ->get();
        }
        
        return view('dashboard', compact('orders', 'messages', 'admin'));
    }

    public function sendMessage(Request $request)
    {
        $request->validate([
            'message' => 'required|string|min:2',
        ]);
        
        $admin = User::where('role', 'admin')->first();
        if (!$admin) {
            return back()->with('error', 'Le support commercial n\'est pas disponible actuellement.');
        }
        
        Message::create([
            'sender_id' => Auth::id(),
            'receiver_id' => $admin->id,
            'message' => $request->message,
            'subject' => 'Discussion Client-Support',
            'is_read' => false
        ]);
        
        return back()->with('success', 'Votre message a bien été envoyé au support.');
    }
}
