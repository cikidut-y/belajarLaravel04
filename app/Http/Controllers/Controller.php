<?php

namespace App\Http\Controllers;

use App\Models\CategoryProduct;

class CategoryController extends Controller
{
    public function index()
    {
        $categories = CategoryProduct::all();

        return view('category.index', compact('categories'));
    }
}
