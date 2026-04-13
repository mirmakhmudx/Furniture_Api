<?php

namespace App\Http\Controllers\Category;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreCategoryRequest;
use App\Http\Requests\UpdateCategoryRequest;
use App\Http\Resources\CategoryResource;
use App\Models\Category;
use App\routes\api;

class CategoryController extends Controller
{

    public function index()
    {
         return Category::all();
    }

    

    public function show(Category $category)
    {
        $category->load('childCategories.childCategories');

        return $this->response(new CategoryResource($category));
    }
}
