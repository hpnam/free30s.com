<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Platform;
use App\Models\ServiceCategory;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ServiceCategoryController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request): View
    {
        $query = ServiceCategory::query();

        if ($request->filled('search')) {
            $search = $request->input('search');
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('code', 'like', "%{$search}%");
            });
        }

        if ($request->filled('platform_id')) {
            $platformId = (int) $request->input('platform_id');
            $query->where('platform_id', $platformId);
        }

        $categories = $query->with('platform')->latest()->paginate(15);
        $platforms = Platform::orderBy('name')->get(['id', 'name']);

        return view('admin.service-categories.index', compact('categories', 'platforms'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create(): View
    {
        $platforms = Platform::orderBy('name')->get(['id', 'name']);

        return view('admin.service-categories.create', compact('platforms'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request): RedirectResponse
    {
        $data = $this->validateCategory($request);
        ServiceCategory::create($data);

        return redirect()->route('admin.service-categories.index')->with('success', __('Category created successfully.'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(ServiceCategory $serviceCategory): View
    {
        $platforms = Platform::orderBy('name')->get(['id', 'name']);

        return view('admin.service-categories.edit', compact('serviceCategory', 'platforms'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, ServiceCategory $serviceCategory): RedirectResponse
    {
        $data = $this->validateCategory($request, $serviceCategory->id);
        $serviceCategory->update($data);

        return redirect()->route('admin.service-categories.index')->with('success', __('Category updated successfully.'));
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(ServiceCategory $serviceCategory): RedirectResponse
    {
        $serviceCategory->delete();

        return redirect()->route('admin.service-categories.index')->with('success', __('Category deleted successfully.'));
    }

    /**
     * Validate incoming request for categories.
     */
    private function validateCategory(Request $request, ?int $categoryId = null): array
    {
        $rules = [
            'platform_id' => ['required', 'integer', 'exists:platforms,id'],
            'name' => ['required', 'string', 'max:255'],
            'code' => ['required', 'string', 'max:255', 'unique:service_categories,code' . ($categoryId ? ',' . $categoryId : '')],
            'description' => ['nullable', 'string'],
            'featured_image' => ['nullable', 'string', 'max:255'],
        ];

        return $request->validate($rules);
    }
}
