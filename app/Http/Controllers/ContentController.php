<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class ContentController extends Controller
{
    public function about(): Response
    {
        return Inertia::render('Info/About');
    }

    public function contacts(): Response
    {
        return Inertia::render('Info/Contacts');
    }

    public function delivery(): Response
    {
        return Inertia::render('Info/Delivery');
    }

    public function terms(): Response
    {
        return Inertia::render('Info/Privacy');
    }
}
