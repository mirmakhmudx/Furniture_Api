<?php

namespace App\Http\Controllers\Product;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreProductRequest;
use App\Http\Requests\UpdateProductRequest;
use App\Http\Resources\ProductResource;
use App\Models\Product;
use Illuminate\Auth\Access\Gate;
use Illuminate\Http\Client\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Auth;


class ProductController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth:sanctum');
    }

    public function index()
    {
        return $this->response(ProductResource::collection(Product::query()->paginate(10)));
    }

    public function store(StoreProductRequest $request)
    {
        $product = Product::create($request->toArray());
        return $this->success( 'product created', new ProductResource($product));
    }

    public function show(Product $product)
    {
        $product->load(['stocks', 'category', 'discounts']);
        return new ProductResource($product);
    }

    public function destroy(Request $request, Product $product)
    {   
         abort_unless($request->user()->can('product:delete'), 403);

        Storage::delete($product->photos()->pluck('path')->toArray());
        $product->photos()->delete();

        $product->delete();

        return $this->response('product deleted successfully');
    }

    public function related(Product $product)
    {
        return $this->response(
            ProductResource::collection(Product::query()->where('category_id', $product->category_id)->limit(5)->get())
        );
    }
}
