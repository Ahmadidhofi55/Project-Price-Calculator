<?php
namespace App\Http\Controllers;

use App\Models\ActivityLog;
use App\Models\Service;
use App\Models\ServiceCategory;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ServiceController extends Controller
{
    public function index()
    {
        $services = Service::with('category')->latest()->paginate(10);
        return view('services.index', compact('services'));
    }

    public function create()
    {
        $categories = ServiceCategory::all();
        return view('services.create', compact('categories'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'service_name'        => 'required|string|max:255',
            'service_category_id' => 'nullable|exists:service_categories,id',
            'base_price'          => 'required|numeric|min:0',
            'description'         => 'nullable|string',
            'is_active'           => 'boolean',
        ]);

        // Checkbox HTML return '1' or null, so we force boolean
        $validated['is_active'] = $request->has('is_active');

        $service = Service::create($validated);
        ActivityLog::create([
            'user_id' => Auth::id(),
            'action'  => 'Created Service: ' . $service->service_name,
            'ip_address'   => request()->ip() ?? '127.0.0.1',
            'user_agent'   => request()->header('User-Agent'),
        ]);
        return redirect()->route('services.index')->with('success', 'Service created successfully.');
    }

    public function show($id)
    {
        $service = Service::with('category')->findOrFail($id);
        return view('services.show', compact('service'));
    }

    public function edit($id)
    {
        $service    = Service::findOrFail($id);
        $categories = ServiceCategory::all();
        return view('services.edit', compact('service', 'categories'));
    }

    public function update(Request $request, $id)
    {
        $service = Service::findOrFail($id);

        $validated = $request->validate([
            'service_name'        => 'required|string|max:255',
            'service_category_id' => 'nullable|exists:service_categories,id',
            'base_price'          => 'required|numeric|min:0',
            'description'         => 'nullable|string',
        ]);

        $validated['is_active'] = $request->has('is_active');

        $service->update($validated);

        ActivityLog::create([
            'user_id' => Auth::id(),
            'action'  => 'Updated Service: ' . $service->service_name,
            'ip_address'   => request()->ip() ?? '127.0.0.1',
            'user_agent'   => request()->header('User-Agent'),
        ]);
        return redirect()->route('services.index')->with('success', 'Service updated successfully.');
    }

    public function destroy($id)
    {
        $service = Service::findOrFail($id);
        $service->delete();
        ActivityLog::create([
            'user_id' => Auth::id(),
            'action'  => 'Deleted Service: ' . $service->service_name,
            'ip_address'   => request()->ip() ?? '127.0.0.1',
            'user_agent'   => request()->header('User-Agent'),
        ]);
        return redirect()->route('services.index')->with('success', 'Service deleted successfully.');
    }
}
