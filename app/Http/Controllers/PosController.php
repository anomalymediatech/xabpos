<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Category;
use Inertia\Inertia;
use Illuminate\Http\Request;

class PosController extends Controller
{
    /**
     * Display the POS index page with products and categories.
     */
    public function index()
    {
        return Inertia::render('PosIndex', [
            'products' => Product::with('category')->get(),
            'categories' => Category::all(),
        ]);
    }
}
