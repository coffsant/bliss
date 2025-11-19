<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function index()
    {
        return view('home');
    }

    public function login()
    {
        return view('auth.login');
    }

    public function register()
    {
        return view('auth.register');
    }

    public function profile()
    {
        return view('profile');
    }

    public function logout()
    {
        return redirect('/');
    }

    public function menu()
    {
        return view('menu');
    }

    public function product($id)
    {
        return view('product', ['productId' => $id]);
    }

    public function cart()
    {
        return view('cart');
    }

    public function checkout()
    {
        return view('checkout');
    }

    public function customCake()
    {
        return view('custom-cake');
    }

    public function fillings()
    {
        return view('fillings');
    }

    public function delivery()
    {
        return view('delivery');
    }

    public function contacts()
    {
        return view('contacts');
    }
}
