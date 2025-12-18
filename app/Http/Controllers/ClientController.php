<?php
namespace App\Http\Controllers;

use App\Models\ActivityLog;
use App\Models\Client;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ClientController extends Controller
{
    public function index()
    {
        $clients = Client::latest()->paginate(10);

        return view('clients.index', compact('clients'));
    }

    public function create()
    {
        return view('clients.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name'    => 'required|string|max:255',
            'email'   => 'nullable|email|unique:clients,email',
            'phone'   => 'nullable|string|max:20',
            'address' => 'nullable|string',
        ]);

        $client = Client::create($validated);

        ActivityLog::create([
            'user_id' => Auth::id(),
            'action'  => 'Created client: ' . $client->name,
            'ip_address'   => request()->ip() ?? '127.0.0.1',
            'user_agent'   => request()->header('User-Agent'),
        ]);

        return redirect()->route('clients.index')
            ->with('success', 'Client successfully added!');
    }

    public function show($id)
    {
        $client = Client::findOrFail($id);

        return view('clients.show', compact('client'));
    }

    public function edit($id)
    {
        $client = Client::findOrFail($id);

        return view('clients.edit', compact('client'));
    }

    public function update(Request $request, $id)
    {
        $client = Client::findOrFail($id);

        $validated = $request->validate([
            'name'    => 'required|string|max:255',
            'email'   => 'nullable|email|unique:clients,email,' . $id,
            'phone'   => 'nullable|string|max:20',
            'address' => 'nullable|string',
        ]);

        $client->update($validated);
        ActivityLog::create([
            'user_id' => Auth::id(),
            'action'  => 'Updated client: ' . $client->name,
            'ip_address'   => request()->ip() ?? '127.0.0.1',
            'user_agent'   => request()->header('User-Agent'),
        ]);
        return redirect()->route('clients.index')
            ->with('success', 'Client data has been successfully updated!');
    }

    public function destroy($id)
    {
        $client = Client::findOrFail($id);

        if ($client->projects()->exists()) {
            return redirect()->route('clients.index')
                ->with('error', 'Cannot delete client because they have associated projects. Please delete or reassign the projects first.');
        }

        $client->delete();

         ActivityLog::create([
            'user_id' => Auth::id(),
            'action' => 'Deleted client: ' . $client->name,
            'ip_address'   => request()->ip() ?? '127.0.0.1',
            'user_agent'   => request()->header('User-Agent'),
        ]);
        return redirect()->route('clients.index')
            ->with('success', 'Client has been successfully deleted.');
    }
}
