<?php

namespace App\Http\Controllers;

use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Foundation\Bus\DispatchesJobs;
use Illuminate\Foundation\Validation\ValidatesRequests;
use Illuminate\Routing\Controller as BaseController;

class Controller extends BaseController
{
    public function index()
    {
        $post = "Meu Blog Laravel";
        return view('posts.index', ['post' => $post]);
    }
    use AuthorizesRequests, DispatchesJobs, ValidatesRequests;
}
