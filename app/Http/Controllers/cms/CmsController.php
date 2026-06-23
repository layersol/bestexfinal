<?php

namespace App\Http\Controllers\Cms;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class CmsController extends Controller
{
    public function index()
    {
        // return view('cms.index'); // create this Blade file later
    }

    public function about()
    {
        return view('cms.about');
    }

    public function contact()
    {
        return view('cms.contact');
    }

    public function blogs()
    {
        return view('cms.blogs');
    }

    public function services()
    {
        return view('cms.services');
    }
}
