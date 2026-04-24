<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Deal;
use App\Models\Contact;
use App\Models\Task;

class DashboardController extends Controller
{
    public function index()
    {
        $user = auth()->user();

        // High Level KPIs
        $pipelineValue = Deal::where('user_id', $user->id)->whereNotIn('stage', ['Won', 'Lost'])->sum('expected_revenue');
        $wonValue = Deal::where('user_id', $user->id)->where('stage', 'Won')->sum('expected_revenue');
        $activeDealsCount = Deal::where('user_id', $user->id)->whereNotIn('stage', ['Won', 'Lost'])->count();
        $tasksCount = Task::where('user_id', $user->id)->where('is_completed', false)->count();

        // Chart Data: Deals by Stage
        $dealsByStageRaw = Deal::selectRaw('stage, count(*) as count')
            ->where('user_id', $user->id)
            ->groupBy('stage')
            ->get();
        $dealsByStage = $dealsByStageRaw->pluck('count', 'stage')->toArray();

        // Upcoming tasks
        $upcomingTasks = Task::with('taskable')
            ->where('user_id', $user->id)
            ->where('is_completed', false)
            ->orderBy('due_date', 'asc')
            ->take(5)
            ->get();

        return view('dashboard', compact('pipelineValue', 'wonValue', 'activeDealsCount', 'tasksCount', 'dealsByStage', 'upcomingTasks'));
    }
}
