<?php

namespace App\Http\Controllers;

use App\Models\Category;
use Illuminate\Http\Request;

class ServiceController extends Controller
{
   public function index()
{
    $categories = \App\Models\Category::with('services')->get();

    return view('booking.services', compact('categories'));
}
}