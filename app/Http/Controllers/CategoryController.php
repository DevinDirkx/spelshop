<?php

namespace App\Http\Controllers;
use App\Models\Category;
use Illuminate\Http\Request;

class CategoryController extends Controller
{
    public function index()
{
    // Lijst alle categorieën ophalen
    $categories = Category::all();
    return view('categories.index', compact('categories'));
}
}

