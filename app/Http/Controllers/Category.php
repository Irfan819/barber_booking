<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Category;

class CategoryController extends Controller
{
    public function services()
    {
        $categories = Category::with('services')->get();
        return view('booking.services', compact('categories'));
    }
}
