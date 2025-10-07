<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class PostsController extends Controller
{
    //

    public function index($id) {
        return 'It is working '.$id;
    }

    public function show($id) {
        return "this is the show method...".$id;
    }

    public function contact() {
        // return view('contact');

        $people = ['Edwin','John','Doe','Jane'];
        return view('contact',compact('people'));

    }

    public function post() {
        return view('post');
    }

    public function show_post($id,$name,$lastna) {
        // return view('post')->with('id',$id);
        return view('post',compact('id','name','lastna'));
    }





}
