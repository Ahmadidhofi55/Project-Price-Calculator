<?php
namespace App\Http\Controllers;

use App\Models\ActivityLog;
use App\Models\Client;
use App\Models\PaymentMethod;
use App\Models\project;
use App\Models\ProjectItem;
use App\Models\Service;
use App\Models\setting;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ProjectController extends Controller
{
    public function index()
    {
        $projects = Project::with('client')->latest()->paginate(10);
        return view('projects.index', compact('projects'));
    }

    public function create()
    {
        $clients = Client::orderBy('name')->get();
        return view('projects.create', compact('clients'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title'          => 'required|string|max:255',
            'client_id'      => 'required|exists:clients,id',
            'start_date'     => 'required|date',
            'deadline'       => 'nullable|date|after_or_equal:start_date',
            'project_status' => 'required|in:cart,deal,processing,done,cancel',
            'description'    => 'nullable|string',
        ]);

        $project = Project::create($validated);
        ActivityLog::create([
            'user_id' => Auth::id(),
            'action'  => 'Created Project: ' . $project->title,
            'ip_address'   => request()->ip() ?? '127.0.0.1',
            'user_agent'   => request()->header('User-Agent'),
        ]);
        return redirect()->route('projects.show', $project->id)
            ->with('success', 'Project created! Please add items below.');
    }

    public function show($id)
    {
        $project        = Project::with(['client', 'items', 'transactions.paymentMethod'])->findOrFail($id);
        $paymentMethods = PaymentMethod::where('is_active', true)->get();
        $services       = Service::all();
        return view('projects.show', compact('project', 'paymentMethods', 'services'));
    }

    public function edit($id)
    {
        $project = Project::findOrFail($id);
        $clients = Client::orderBy('name')->get();
        return view('projects.edit', compact('project', 'clients'));
    }

    public function update(Request $request, $id)
    {
        $project   = Project::findOrFail($id);
        $validated = $request->validate([
            'title'          => 'required|string',
            'client_id'      => 'required',
            'start_date'     => 'required|date',
            'deadline'       => 'nullable|date',
            'project_status' => 'required|in:cart,deal,processing,done,cancel',
            'description'    => 'nullable',
        ]);

        $project->update($validated);
        ActivityLog::create([
            'user_id' => Auth::id(),
            'action'  => 'Updated Project: ' . $project->title,
            'ip_address'   => request()->ip() ?? '127.0.0.1',
            'user_agent'   => request()->header('User-Agent'),
        ]);
        return redirect()->route('projects.show', $id)->with('success', 'Project updated.');
    }

    public function destroy($id)
    {
        $project = Project::findOrFail($id);
        $project->delete();
        return redirect()->route('projects.index')->with('success', 'Project deleted.');
    }

    public function storeItem(Request $request, Project $project)
    {
        $request->validate([
            'item_name'     => 'required|string',
            'price_at_deal' => 'required|numeric|min:0',
            'quantity'      => 'required|integer|min:1',
            'service_id'    => 'nullable|exists:services,id',
        ]);

        $item = ProjectItem::create([
            'project_id'    => $project->id,
            'service_id'    => $request->service_id,
            'item_name'     => $request->item_name,
            'price_at_deal' => $request->price_at_deal,
            'quantity'      => $request->quantity,
            'subtotal'      => $request->price_at_deal * $request->quantity,
            'notes'         => $request->notes,
        ]);
        ActivityLog::create([
            'user_id' => Auth::id(),
            'action'  => 'Added item to Project: ' . $project->id,
            'ip_address'   => request()->ip() ?? '127.0.0.1',
            'user_agent'   => request()->header('User-Agent'),
        ]);
        return redirect()->route('projects.show', $project->id)
            ->with('success', 'Item added.');
    }

    public function destroyItem($itemId)
    {
        $item      = ProjectItem::findOrFail($itemId);
        $projectId = $item->project_id;
        $item->delete();
        ActivityLog::create([
            'user_id' => Auth::id(),
            'action'  => 'Removed item from Project: ' . $projectId,
            'ip_address'   => request()->ip() ?? '127.0.0.1',
            'user_agent'   => request()->header('User-Agent'),
        ]);
        return redirect()->route('projects.show', $projectId)
            ->with('success', 'Item removed.');
    }

    public function editItem($itemId)
    {
        $item     = ProjectItem::with('project')->findOrFail($itemId);
        $services = Service::where('is_active', true)->orderBy('service_name')->get();
        return view('projects.items_edit', compact('item', 'services'));
    }

    public function updateItem(Request $request, $itemId)
    {
        $item = ProjectItem::findOrFail($itemId);

        $request->validate([
            'item_name'     => 'required',
            'price_at_deal' => 'required|numeric|min:0',
            'quantity'      => 'required|integer|min:1',
        ]);

        $item->update([
            'item_name'     => $request->item_name,
            'price_at_deal' => $request->price_at_deal,
            'quantity'      => $request->quantity,
            'subtotal'      => $request->price_at_deal * $request->quantity,
            'notes'         => $request->notes,
            'service_id'    => $request->service_id,
        ]);
        ActivityLog::create([
            'user_id' => Auth::id(),
            'action'  => 'Updated item in Project: ' . $item->project_id,
            'ip_address'   => request()->ip() ?? '127.0.0.1',
            'user_agent'   => request()->header('User-Agent'),
        ]);
        return redirect()->route('projects.show', $item->project_id)
            ->with('success', 'Item updated.');
    }

    public function updatePayment(Request $request, $id)
    {
        $project = Project::findOrFail($id);

        $validated = $request->validate([
            'total_paid'     => 'required|numeric|min:0',
            'project_status' => 'required|in:cart,deal,processing,done,cancel',
        ]);

        $project->total_paid     = $validated['total_paid'];
        $project->project_status = $validated['project_status'];

        if ($project->total_paid >= $project->grand_total && $project->grand_total > 0) {
            $project->payment_status = 'paid';
        } elseif ($project->total_paid > 0) {
            $project->payment_status = 'partial';
        } else {
            $project->payment_status = 'unpaid';
        }

        $project->save();
         ActivityLog::create([
            'user_id' => Auth::id(),
            'action' => 'Updated Payment Status: ' . $project->title,
            'ip_address'   => request()->ip() ?? '127.0.0.1',
            'user_agent'   => request()->header('User-Agent'),
        ]);
        return redirect()->back()->with('success', 'Payment & Status updated successfully.');
    }

    public function printInvoice($id)
    {
        $project        = Project::with(['client', 'items'])->findOrFail($id);
        $companyName    = Setting::getValue('company_name', 'MY COMPANY');
        $companyEmail   = Setting::getValue('company_email', 'email@company.com');
        $companyPhone   = Setting::getValue('company_phone', '-');
        $companyAddress = Setting::getValue('company_address', '-');
        $companyLogo    = Setting::getValue('company_logo');

        $bankAccount = Setting::getValue('bank_account');
        $invoiceNote = setting::getValue('invoice_note', 'Thank you for your business!');

        return view('projects.invoice', compact(
            'project',
            'companyName',
            'companyEmail',
            'companyPhone',
            'companyAddress',
            'companyLogo',
            'bankAccount',
            'invoiceNote'
        ));
    }
}
