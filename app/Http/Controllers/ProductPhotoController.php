<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreProductPhotoRequest;
use App\Models\Photo;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ProductPhotoController extends Controller
{

    public function __construct()
    {
        $this->middleware('auth:sanctum');
    }

    public function index(Product $product)
    {
        return $product->photos;
    }


    public function store (StoreProductPhotoRequest $request, Product $product)
    {
        foreach($request->photos as $photo)
        {
            $path = $photo->store('products/'. $product->id, 'public');
            $fullName = $photo->getClientOriginalName();
            
            $product->photos()->create([
                'full_name' => $fullName,
                'path' => $path,
            ]);
        }
        return $this->success('product added successfully');
    }

    public function destroy (Product $product, Photo $photo)
    {
        Storage::delete($photo->path);
        $photo->delete();

        return $this->response('product deleted successfully');
    }
}
