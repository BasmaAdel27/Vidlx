<?php

namespace App\Http\Controllers\Site;

use App\Helpers\SettingsHelper;
use App\Http\Controllers\Controller;
use App\Models\Article;
use Illuminate\Http\Request;

class BlogController extends Controller
{
    public function index()
    {
        $blogs = Article::paginate(9);
        $settings = (new SettingsHelper)->getAllSettings();
        return view('front.blogs.index', compact('blogs', 'settings'));
    }


    public function show($id)
    {
        $blog = Article::findOrfail($id);
        $date = \Carbon\Carbon::parse($blog->created_at)->locale('ar')->translatedFormat('d F, Y');
        $blog->increment('views');
        $settings = (new SettingsHelper)->getAllSettings();

        return view('front.blogs.show', compact('blog', 'date','settings'));
    }
}
