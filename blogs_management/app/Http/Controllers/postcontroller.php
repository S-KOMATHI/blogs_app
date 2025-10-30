<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class postcontroller extends Controller
{
    public function index(){
        return view("backend.posts.index");
    }

    public function create(){
        return view("backend.posts.creat");

}
public function store(Request $request){
    //logic to store post
    $this->validate($request,[
        'title'=>'required|max:255',
        'content'=>'required'
    ]);
}
}
