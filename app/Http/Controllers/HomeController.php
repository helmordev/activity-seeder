<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Post;
use App\Models\Products;
use App\Models\User;

class HomeController extends Controller
{
    public function index(Request $request)
    {
        $posts = Post::latest()->paginate(20);
        $products = Products::latest()->paginate(21);
        $users = User::latest()->paginate(18);

        return view('home', compact('posts', 'products', 'users'));
    }
}
