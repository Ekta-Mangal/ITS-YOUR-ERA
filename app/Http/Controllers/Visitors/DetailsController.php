<?php

namespace App\Http\Controllers\Visitors;

use App\Http\Controllers\Controller;
use Exception;

class DetailsController extends Controller
{
    public function show()
    {
        try {
            return view('visitors.aboutus');
        } catch (Exception $e) {
            return back()->with('error', 'Something went wrong');
        }
    }
}
