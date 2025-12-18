<?php
namespace App\Http\Controllers;

use App\Models\ActivityLog;
use App\Models\ServiceCategory;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ServiceCategoryController extends Controller
{
    public function index()
    {
        $categories = ServiceCategory::latest()->paginate(10);
        return view('service_categories.index', compact('categories'));
    }

    public function create()
    {
        return view('service_categories.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name'        => 'required|string|max:255',
            'description' => 'nullable|string',
        ]);

        $category = ServiceCategory::create($request->all());
        ActivityLog::create([
            'user_id' => Auth::id(),
            'action'  => 'Created Category: ' . $category->name,
            'ip_address'   => request()->ip() ?? '127.0.0.1',
            'user_agent'   => request()->header('User-Agent'),
        ]);
        return redirect()->route('categories.index')->with('success', 'Category created successfully.');
    }

    public function show($id)
    {
        $category = ServiceCategory::findOrFail($id);
        return view('service_categories.show', compact('category'));
    }

    public function edit($id)
    {
        $category = ServiceCategory::findOrFail($id);
        return view('service_categories.edit', compact('category'));
    }

    public function update(Request $request, $id)
    {
        $category = ServiceCategory::findOrFail($id);

        $request->validate([
            'name'        => 'required|string|max:255',
            'description' => 'nullable|string',
        ]);

        $category->update($request->all());
        ActivityLog::create([
            'user_id' => Auth::id(),
            'action'  => 'Updated Category: ' . $category->name,
            'ip_address'   => request()->ip() ?? '127.0.0.1',
            'user_agent'   => request()->header('User-Agent'),
        ]);
        return redirect()->route('categories.index')->with('success', 'Category updated successfully.');
    }

    public function destroy($id)
    {
        $category = ServiceCategory::findOrFail($id);
        if ($category->services()->exists()) {
            return redirect()->route('categories.index')->with('error', 'Cannot delete category because it is used by active services.');
        }

        $category->delete();
          ActivityLog::create([
            'user_id' => Auth::id(),
            'action' => 'Deleted Category: ' . $category->name,
            'ip_address'   => request()->ip() ?? '127.0.0.1',
            'user_agent'   => request()->header('User-Agent'),
        ]);
        return redirect()->route('categories.index')->with('success', 'Category deleted successfully.');
    }
}
