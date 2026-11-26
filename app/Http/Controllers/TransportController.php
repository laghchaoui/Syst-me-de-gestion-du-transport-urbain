<?php

    namespace App\Http\Controllers;

    use App\Models\Transports;
    use Illuminate\Http\Request;

    class TransportController extends Controller
    {
        public function index()
        {
            $transports = Transports::all();

            return view('index', compact('transports'));
        }
    }