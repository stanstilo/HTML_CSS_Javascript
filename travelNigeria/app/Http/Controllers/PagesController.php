<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class PagesController extends Controller
{
    public function index(){
        
        return view('pages.index');
        }

    public function about(){
                
        return view('pages.about');
         }

    public function services(){
                
         return view('pages.services');
        }

    public function gallery(){
        
        return view('pages.gallery');
        }
    public function contact(){
                    
        return view('pages.contact');
        }

    public function farm(){
                    
            return view('pages.farm');
        }
        public function onlinestore(){
                    
            return view('pages.onlinestore');
        }
}
