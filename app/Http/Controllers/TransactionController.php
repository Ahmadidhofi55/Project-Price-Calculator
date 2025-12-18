<?php
namespace App\Http\Controllers;

use App\Models\ActivityLog;
use App\Models\Transaction;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class TransactionController extends Controller
{
    public function index()
    {
        $transactions = Transaction::with(['project.client', 'paymentMethod'])
            ->latest('transaction_date')
            ->paginate(10);
        return view('transactions.index', compact('transactions'));
    }

    public function show($id)
    {
        $transaction = Transaction::with(['project.client', 'paymentMethod'])->findOrFail($id);

        return view('transactions.show', compact('transaction'));
    }

    public function update(Request $request, $id)
    {
        $transaction = Transaction::findOrFail($id);

        $request->validate([
            'status' => 'required|in:pending,verified,rejected',
            'notes'  => 'nullable|string|max:1000',
        ]);

        $transaction->update([
            'status' => $request->status,
            'notes'  => $request->notes,
        ]);

        ActivityLog::create([
            'user_id' => Auth::id(),
            'action'  => 'Transaction status updated: ' . $transaction->invoice_number,
            'ip_address'   => request()->ip() ?? '127.0.0.1',
            'user_agent'   => request()->header('User-Agent'),
        ]);
        return redirect()->back()->with('success', 'Transaction status updated successfully.');
    }

    public function store(Request $request, $projectId)
    {
        $project = \App\Models\Project::findOrFail($projectId);

        $request->validate([
            'transaction_date'  => 'required|date',
            'amount'            => 'required|numeric|min:1',
            'payment_method_id' => 'required|exists:payment_methods,id',
            'payment_type'      => 'required|string',
            'proof_image'       => 'nullable|image|mimes:jpeg,png,jpg,webp|max:2048',
            'description'       => 'nullable|string',
        ]);

        $imagePath = null;
        if ($request->hasFile('proof_image')) {
            $imagePath = $request->file('proof_image')->store('payment_proofs', 'public');
        }

        $invoiceNumber = 'INV/' . date('Ym') . '/' . strtoupper(bin2hex(random_bytes(3)));

        Transaction::create([
            'project_id'        => $project->id,
            'invoice_number'    => $invoiceNumber,
            'transaction_date'  => $request->transaction_date,
            'amount'            => $request->amount,
            'payment_method_id' => $request->payment_method_id,
            'payment_type'      => $request->payment_type,
            'proof_image'       => $imagePath,
            'description'       => $request->description,
            'status'            => 'pending',
        ]);

        $totalPaid = $project->transactions()->where('status', '!=', 'rejected')->sum('amount');

        $status = 'unpaid';
        if ($totalPaid >= $project->grand_total && $project->grand_total > 0) {
            $status = 'paid';
        } elseif ($totalPaid > 0) {
            $status = 'partial';
        }

        $project->update([
            'total_paid'     => $totalPaid,
            'payment_status' => $status,
        ]);
        ActivityLog::create([
            'user_id' => Auth::id(),
            'action'  => 'Recorded Payment: ' . $invoiceNumber,
            'ip_address'   => request()->ip() ?? '127.0.0.1',
            'user_agent'   => request()->header('User-Agent'),
        ]);
        return redirect()->back()->with('success', 'Payment recorded successfully.');
    }
}
