<?php

namespace App\Http\Controllers;

use App\Models\Car;
use App\Models\Brand;
use App\Models\Review;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CarController extends Controller
{
    public function index(Request $request)
    {
        $brands = Brand::all();
        
        $query = Car::with('brand');
        
        // Search keyword
        if ($request->filled('keyword')) {
            $keyword = $request->keyword;
            $query->where(function($q) use ($keyword) {
                $q->where('model', 'like', '%' . $keyword . '%')
                  ->orWhereHas('brand', function($b) use ($keyword) {
                      $b->where('name', 'like', '%' . $keyword . '%');
                  });
            });
        }
        
        // Brand filter
        if ($request->filled('brand_id')) {
            $query->where('brand_id', $request->brand_id);
        }
        
        // Condition filter (neuf/occasion)
        if ($request->filled('condition')) {
            $query->where('condition', $request->condition);
        }
        
        // Fuel filter
        if ($request->filled('fuel_type')) {
            $query->where('fuel_type', $request->fuel_type);
        }
        
        // Transmission filter
        if ($request->filled('transmission')) {
            $query->where('transmission', $request->transmission);
        }
        
        // Price min/max
        if ($request->filled('price_min')) {
            $query->where('price', '>=', $request->price_min);
        }
        if ($request->filled('price_max')) {
            $query->where('price', '<=', $request->price_max);
        }
        
        // Sorting
        $sort = $request->input('sort', 'default');
        switch ($sort) {
            case 'price_asc':
                $query->orderBy('price', 'asc');
                break;
            case 'price_desc':
                $query->orderBy('price', 'desc');
                break;
            case 'newest':
                $query->orderBy('created_at', 'desc');
                break;
            case 'mileage_asc':
                $query->orderBy('mileage', 'asc');
                break;
            default:
                $query->orderBy('is_featured', 'desc')->orderBy('created_at', 'desc');
                break;
        }
        
        $cars = $query->paginate(12)->withQueryString();
        
        return view('catalogue.index', compact('cars', 'brands'));
    }

    public function show($slug)
    {
        $car = Car::with(['brand', 'reviews.user'])
            ->where('slug', $slug)
            ->firstOrFail();
            
        // Get similar cars
        $similarCars = Car::with('brand')
            ->where('brand_id', $car->brand_id)
            ->where('id', '!=', $car->id)
            ->take(3)
            ->get();
            
        return view('catalogue.show', compact('car', 'similarCars'));
    }

    public function storeReview(Request $request, $id)
    {
        $request->validate([
            'rating' => 'required|integer|min:1|max:5',
            'comment' => 'required|string|min:5',
        ]);
        
        $car = Car::findOrFail($id);
        
        Review::create([
            'car_id' => $car->id,
            'user_id' => Auth::id(),
            'rating' => $request->rating,
            'comment' => $request->comment,
            'is_approved' => false, // requires admin approval
        ]);
        
        return back()->with('success', 'Votre avis a été soumis avec succès et est en attente de modération.');
    }
}
