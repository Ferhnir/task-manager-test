<?php

namespace App\Http\Controllers;

use App\Models\Project;
use Illuminate\Http\Request;
use Inertia\Inertia;

class ProjectTaskController extends Controller
{
    public function index(Request $request, Project $project): \Inertia\Response
    {
        return Inertia::render('Tasks', [
            'tasks' => $project->tasks()->select(['id', 'name', 'order'])->get()->toArray(),
        ]);
    }
}
