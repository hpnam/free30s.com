<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\BoosterService;
use App\Models\ServiceCategory;
use Illuminate\Http\Request;

class BoosterServiceController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $query = BoosterService::query();

        // Filter by status
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        // Filter by operation_mode
        if ($request->filled('operation_mode')) {
            $query->where('operation_mode', $request->operation_mode);
        }

        // Filter by category
        if ($request->filled('category_id')) {
            $categoryId = (int) $request->category_id;
            $query->whereHas('categories', function ($q) use ($categoryId) {
                $q->where('service_categories.id', $categoryId);
            });
        }

        // Search by name or code
        if ($request->filled('search')) {
            $query->where(function ($q) use ($request) {
                $q->where('name', 'like', '%' . $request->search . '%')
                  ->orWhere('code', 'like', '%' . $request->search . '%');
            });
        }

        $services = $query->with('categories:id,name')->latest()->paginate(15);
        $categories = ServiceCategory::orderBy('name')->get(['id', 'name']);

        return view('admin.booster-services.index', compact('services', 'categories'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $categories = ServiceCategory::orderBy('name')->get(['id', 'name']);

        return view('admin.booster-services.create', compact('categories'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $this->validateService($request);
        $categoryIds = array_map('intval', $validated['category_ids'] ?? []);
        unset($validated['category_ids']);

        $service = BoosterService::create($validated);
        $service->categories()->sync($categoryIds);

        return redirect()->route('admin.booster-services.index')->with('success', __('Service created successfully.'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(BoosterService $boosterService)
    {
        $categories = ServiceCategory::orderBy('name')->get(['id', 'name']);
        $boosterService->load('categories:id');

        return view('admin.booster-services.edit', compact('boosterService', 'categories'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, BoosterService $boosterService)
    {
        $validated = $this->validateService($request, $boosterService->id);
        $categoryIds = array_map('intval', $validated['category_ids'] ?? []);
        unset($validated['category_ids']);

        $boosterService->update($validated);
        $boosterService->categories()->sync($categoryIds);

        return redirect()->route('admin.booster-services.index')->with('success', __('Service updated successfully.'));
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(BoosterService $boosterService)
    {
        $boosterService->delete();
        return redirect()->route('admin.booster-services.index')->with('success', __('Service deleted successfully.'));
    }

    /**
     * Validate the request.
     */
    private function validateService(Request $request, $serviceId = null)
    {
        $rules = [
            'name' => 'required|string|max:255',
            'code' => 'required|string|max:255|unique:booster_services,code' . ($serviceId ? ',' . $serviceId : ''),
            'featured_image' => 'nullable|string|max:255', // Assuming you persist an image path
            'description' => 'nullable|string',
            'unit_price' => 'required|numeric|min:0',
            'tags' => 'nullable|json',
            'validation_config' => 'nullable|json',
            'api_config' => 'nullable|json',
            'operation_mode' => 'required|in:automation,manual',
            'status' => 'required|in:enable,disable,maintenance',
            'category_ids' => 'nullable|array',
            'category_ids.*' => 'integer|exists:service_categories,id',
        ];

        $validated = $request->validate($rules);

        foreach (['tags', 'validation_config', 'api_config'] as $jsonField) {
            if (!empty($validated[$jsonField]) && is_string($validated[$jsonField])) {
                $decoded = json_decode($validated[$jsonField], true);
                if (json_last_error() === JSON_ERROR_NONE) {
                    $validated[$jsonField] = $decoded;
                }
            }
        }

        return $validated;
    }
}
