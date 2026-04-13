<?php

namespace App\Http\Controllers\Status;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreStatusRequest;
use App\Http\Requests\UpdateStatusRequest;
use App\Models\Status;

class StatusController extends Controller
{
   public function __construct()
   {
       $this->middleware('auth:sanctum');
   }
    public function index()
    {
         return Status::all();
    }
}
