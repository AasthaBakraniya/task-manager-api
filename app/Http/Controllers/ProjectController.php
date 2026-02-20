<?php

namespace App\Http\Controllers;

use App\Models\Project;
use Illuminate\Http\Request;

class ProjectController extends Controller
{
    public function store(Request $request)
    {
        $request->validate([
            'taskGroup' => 'required',
            'title' => 'required',
            'description' => 'nullable',
            'startDate' => 'required|date',
            'endDate' => 'required|date|after_or_equal:startDate',
        ]);

        $project = $request->user()->projects()->create([
            'taskGroup' => $request->taskGroup,
            'title' => $request->title,
            'description' => $request->description,
            'startDate' => $request->startDate,
            'endDate' => $request->endDate,
        ]);

        return response()->json($project, 201);
    }

    public function index(Request $request)
    {
        $query = $request->user()->projects();

        if ($request->has('group')) {
            $query->where('taskGroup', $request->group);
        }

        return response()->json(
            $query->orderBy('startDate', 'desc')->get()
        );
    }


    public function byDate(Request $request, $startDate)
    {
        return response()->json(
            $request->user()
                ->projects()
                ->where('startDate', $startDate)
                ->get()
        );
    }

    public function update(Request $request, $id)
    {
        $project = Project::where('id', $id)
            ->where('user_id', $request->user()->id)
            ->firstOrFail();

        $project->update([
            'taskGroup' => $request->taskGroup,
            'title' => $request->title,
            'description' => $request->description,
            'startDate' => $request->startDate,
            'endDate' => $request->endDate,
        ]);

        return response()->json($project);
    }

    public function destroy(Request $request, $id)
    {
        $project = Project::where('id', $id)
            ->where('user_id', $request->user()->id)
            ->firstOrFail();

        $project->delete();

        return response()->json([
            'message' => 'Project deleted successfully',
        ]);
    }
}
