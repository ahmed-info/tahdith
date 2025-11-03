<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Section;
use App\Models\Article;
use App\Models\Ad;
class DashboardController extends Controller
{
    public function report()
    {
        $sectionCount = Section::count();
        $articleCount = Article::count();
        $adCount = Ad::count();
        return view('dashboard', compact('sectionCount', 'articleCount','adCount'));
    }
}
