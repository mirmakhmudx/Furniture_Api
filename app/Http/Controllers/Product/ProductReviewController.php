<?php

namespace App\Http\Controllers\Product;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreReviewRequest;
use App\Http\Resources\ReviewResource;
use App\Models\Product;

class ProductReviewController extends Controller
{

    public function __construct()
    {
        $this->middleware(['auth:sanctum']);
    }
    public function index(Product $product)
    {
        return $this->response([
            'overal_reting' =>round($product->reviews()->avg('rating'), 1 ),
            'overal_count' =>$product->reviews()->count(),
            'reviews' => ReviewResource::collection($product->reviews()->with('user')->paginate(10)),
        ]);
    }

    public function store(Product $product, StoreReviewRequest $request)
    {
        $review = $product->reviews()->create([
            'user_id' => auth()->id(),
            'rating' => $request->rating,
            'body' => $request->body,
        ]);

    return $this->success('review created successfully',$review);    }
}
