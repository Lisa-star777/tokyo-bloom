<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class CatalogController extends Controller
{
    public function show($category)
    {
        return view('catalog.show', compact('category'));
    }
}