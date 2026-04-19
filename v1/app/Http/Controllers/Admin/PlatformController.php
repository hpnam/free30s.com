<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Platform;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PlatformController extends Controller
{
    public function index(Request $request): View
    {
        $query = Platform::query();

        if ($request->filled('search')) {
            $search = $request->input('search');
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('code', 'like', "%{$search}%");
            });
        }

        $platforms = $query->latest()->paginate(15);

        return view('admin.platforms.index', compact('platforms'));
    }

    public function create(): View
    {
        return view('admin.platforms.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->validatePlatform($request);
        Platform::create($data);

        return redirect()->route('admin.platforms.index')->with('success', __('Platform created successfully.'));
    }

    public function edit(Platform $platform): View
    {
        return view('admin.platforms.edit', compact('platform'));
    }

    public function update(Request $request, Platform $platform): RedirectResponse
    {
        $data = $this->validatePlatform($request, $platform->id);
        $platform->update($data);

        return redirect()->route('admin.platforms.index')->with('success', __('Platform updated successfully.'));
    }

    public function destroy(Platform $platform): RedirectResponse
    {
        $platform->delete();

        return redirect()->route('admin.platforms.index')->with('success', __('Platform deleted successfully.'));
    }

    private function validatePlatform(Request $request, ?int $platformId = null): array
    {
        $rules = [
            'name' => ['required', 'string', 'max:255'],
            'code' => ['required', 'string', 'max:255', 'unique:platforms,code' . ($platformId ? ',' . $platformId : '')],
            'description' => ['nullable', 'string'],
            'featured_image' => ['nullable', 'string', 'max:255'],
        ];

        return $request->validate($rules);
    }
}
