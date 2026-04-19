<?php

namespace App\Http\Controllers;

use App\Models\BoosterService;
use App\Models\Platform;
use Illuminate\View\View;

class WorkspaceController extends Controller
{
    public function __invoke(): View
    {
        $platforms = Platform::with(['serviceCategories' => function ($query) {
            $query->orderBy('name');
        }, 'serviceCategories.boosterServices' => function ($query) {
            $query->where('status', 'enable')->orderBy('name');
        }])->orderBy('name')->get();

        $services = BoosterService::where('status', 'enable')->orderBy('name')->get();

        return view('workspace.index', compact('platforms', 'services'));
    }
}
