<?php

namespace App\Http\Controllers\Product;

use App\Http\Controllers\Controller;
use App\Models\Category;

class CategoryProductController extends Controller
{
    public function index( Category $category)
    {
        return $category->products()->cursorPaginate(10);
    }
}
