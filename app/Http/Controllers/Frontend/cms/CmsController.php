<?php

namespace App\Http\Controllers\frontend\cms;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class CmsController extends Controller
{
    public function contact()
    {
        return view('web.cms.contact');
    }
      public function about()
    {
        return view('web.cms.about');     
    }
      public function blogs()
    {
        return view('web.cms.blogs');     
    }
     public function services()
    {
        return view('web.cms.services');     
    }


    
}
