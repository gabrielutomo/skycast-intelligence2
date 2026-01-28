<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class ExportController extends Controller
{
    public function prediction($id)
    {
        // Logic export
        return response()->download(public_path('temp/export.pdf'));
    }
}