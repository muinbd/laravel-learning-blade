<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class HomeController extends Controller
{
    function index(Request $request)
    {
        $title = "TechWave Podcast";
        $contactButton = false;
        $stack = "Django";
        return view('home.index', ['title' => $title, 'contactButton' => $contactButton, 'stack' => $stack]);
    }
    function about(Request $request)
    {
        $backendTools = ['Django', 'Flask', 'FastAPI', 'Node.js', 'Express.js', 'Ruby on Rails', 'Spring Boot', 'Laravel', 'ASP.NET Core', 'Phoenix'];
        $frontendTools = [];
        return view('home.about', ['backendTools' => $backendTools, 'frontendTools' => $frontendTools]);
    }
    function projects(Request $request)
    {
        return view('home.projects');
    }
    function contact(Request $request)
    {
        return view('home.contact');
    }
}
