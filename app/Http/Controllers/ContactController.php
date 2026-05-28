<?php

namespace App\Http\Controllers;

use App\Models\Car;
use App\Models\ContactRequest;
use Illuminate\Http\Request;

class ContactController extends Controller
{
    public function show(Request $request)
    {
        $selectedCar = null;
        if ($request->filled('car_id')) {
            $selectedCar = Car::with('brand')->find($request->car_id);
        }
        
        $type = $request->input('type', 'contact'); // contact, essai, rdv
        $cars = Car::with('brand')->orderBy('model')->get();
        
        return view('pages.contact', compact('selectedCar', 'type', 'cars'));
    }

    public function submit(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'phone' => 'nullable|string|max:20',
            'subject' => 'nullable|string|max:255',
            'message' => 'required|string|min:10',
            'type' => 'required|string|in:contact,essai,rdv',
            'car_id' => 'nullable|exists:cars,id',
            'captcha' => 'required|string' // mock captcha verification
        ]);
        
        // Mock captcha check
        if (strtolower($request->captcha) !== 'vsp') {
            return back()->withInput()->withErrors(['captcha' => 'Le code de sécurité est incorrect. Veillez saisir "VSP".']);
        }
        
        ContactRequest::create([
            'name' => $request->name,
            'email' => $request->email,
            'phone' => $request->phone,
            'subject' => $request->subject ?: 'Demande de ' . ($request->type === 'essai' ? 'réservation d\'essai' : ($request->type === 'rdv' ? 'rendez-vous en agence' : 'contact')),
            'message' => $request->message,
            'type' => $request->type,
            'car_id' => $request->car_id,
            'status' => 'pending',
        ]);
        
        return back()->with('success', 'Votre demande a bien été transmise à notre équipe commerciale. Nous vous recontacterons sous 24h ouvrées.');
    }
}
