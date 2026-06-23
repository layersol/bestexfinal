<?php

namespace App\Http\Controllers\frontend\hotels;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class hotelsController extends Controller
{
    public function index()
    {

        return view('web.hotels.home');
      
    }
}
