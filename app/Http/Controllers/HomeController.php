<?php

namespace App\Http\Controllers;

use App\Models\Project;
use Illuminate\Http\Request;
use Inertia\Inertia;

class HomeController extends Controller
{
    public function __invoke(Request $request): \Inertia\Response
    {
        return Inertia::render('Welcome', [
            'projects' => Project::query()->select('name', 'id')->get()->toArray(),
        ]);
    }
}
