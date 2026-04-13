<?php

namespace App\Http\Controllers\Favorite;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class FavoriteController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth:sanctum');
    }

    public function index()
    {
        return auth()->user()->favorites()->paginate(10);
    }

    public function store(Request $request): \Illuminate\Http\JsonResponse
    {
        auth()->user()->favorites()->attach($request->product_id);
        return response()->json(['message' => 'Product added to favorites']);
    }

    public function destroy($favorite_id)
    {
        if (auth()->user()->hasFavorite($favorite_id))
        {
            auth()->user()->favorites()->detach($favorite_id);

            return response()->json(['message' => 'Product removed from favorites']);
        }
        return response()->json(['message' => 'Product not added to favorites']);
    }

}

