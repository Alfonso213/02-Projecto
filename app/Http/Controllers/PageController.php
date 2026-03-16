<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class PageController extends Controller
{
    public function home(){
        return view('components.home');
    }

    public function category($category){
        return view('components.category', compact('category'));
    }
    public function tag($tag){
        return view('components.tag', compact('tag'));
    }

    public function thread($thread){
        return view('components.thread', compact('thread'));
    }
}
