<?php

namespace App\Http\Controllers;

use App\Models\Car;
use App\Models\Brand;
use App\Models\BlogPost;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function index()
    {
        $brands = Brand::all();
        
        // Get featured cars
        $featuredCars = Car::with('brand')
            ->where('is_featured', true)
            ->where('stock_count', '>', 0)
            ->take(6)
            ->get();
            
        // Get newest cars
        $newCars = Car::with('brand')
            ->orderBy('created_at', 'desc')
            ->take(4)
            ->get();
            
        // Get latest blog posts
        $posts = BlogPost::orderBy('created_at', 'desc')->take(3)->get();
        
        return view('home', compact('brands', 'featuredCars', 'newCars', 'posts'));
    }

    public function about()
    {
        return view('pages.about');
    }

    public function faq()
    {
        return view('pages.faq');
    }

    public function cgv()
    {
        return view('pages.cgv');
    }

    public function privacy()
    {
        return view('pages.privacy');
    }
}
