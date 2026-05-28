<?php

namespace App\Http\Controllers;

use App\Models\Car;
use Illuminate\Http\Request;

class CompareController extends Controller
{
    public function index()
    {
        $compareIds = session()->get('compare', []);
        
        $cars = [];
        if (!empty($compareIds)) {
            $cars = Car::with('brand')->whereIn('id', $compareIds)->get();
        }
        
        return view('compare.index', compact('cars'));
    }

    public function add($id)
    {
        $compare = session()->get('compare', []);
        
        if (in_array($id, $compare)) {
            return back()->with('info', 'Ce véhicule est déjà dans votre comparateur.');
        }
        
        if (count($compare) >= 3) {
            return back()->with('error', 'Vous ne pouvez pas comparer plus de 3 véhicules simultanément.');
        }
        
        $compare[] = $id;
        session()->put('compare', $compare);
        
        return back()->with('success', 'Véhicule ajouté au comparateur.');
    }

    public function remove($id)
    {
        $compare = session()->get('compare', []);
        
        if (($key = array_search($id, $compare)) !== false) {
            unset($compare[$key]);
            session()->put('compare', array_values($compare));
        }
        
        return back()->with('success', 'Véhicule retiré du comparateur.');
    }
}
