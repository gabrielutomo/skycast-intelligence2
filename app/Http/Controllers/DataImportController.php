<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class DataImportController extends Controller
{
    public function index()
    {
        return view('data.import');
    }
    
    public function importFloodDataset(Request $request)
    {
        return response()->json(['success' => true]);
    }
}