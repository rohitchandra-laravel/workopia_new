<?php

namespace App\Http\Controllers;

use App\Models\JobListing;
use Illuminate\View\View;

class HomeController extends Controller
{
    public function index(): View
    {
        $jobs = JobListing::latest()->take(6)->get();

        return view("page.home", compact("jobs"));
    }
}
