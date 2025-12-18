<?php
namespace App\Http\Controllers;

use App\Models\ActivityLog;
use App\Models\PaymentMethod;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class PaymentController extends Controller
{
    public function index()
    {
        $methods = PaymentMethod::latest()->get();
        return view('payment_methods.index', compact('methods'));
    }

    public function create()
    {
        return view('payment_methods.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'bank_name'      => 'required|string|max:255',
            'account_number' => 'nullable|string|max:50',
            'account_holder' => 'nullable|string|max:255',
            'instructions'   => 'nullable|string',
        ]);

        $payment = PaymentMethod::create([
            'bank_name'      => $request->bank_name,
            'account_number' => $request->account_number,
            'account_holder' => $request->account_holder,
            'instructions'   => $request->instructions,
            'is_active'      => $request->has('is_active'),
        ]);

        ActivityLog::create([
            'user_id' => Auth::id(),
            'action'  => 'Created Payment Method: ' . $payment->bank_name,
            'ip_address'   => request()->ip() ?? '127.0.0.1',
            'user_agent'   => request()->header('User-Agent'),
        ]);

        return redirect()->route('payment-methods.index')
            ->with('success', 'Payment method created successfully.');
    }

    public function show($id)
    {
        $method = PaymentMethod::findOrFail($id);
        return view('payment_methods.show', compact('method'));
    }

    public function edit($id)
    {
        $method = PaymentMethod::findOrFail($id);
        return view('payment_methods.edit', compact('method'));
    }

    public function update(Request $request, $id)
    {
        $method = PaymentMethod::findOrFail($id);

        $request->validate([
            'bank_name'      => 'required|string|max:255',
            'account_number' => 'nullable|string|max:50',
        ]);

        $method->update([
            'bank_name'      => $request->bank_name,
            'account_number' => $request->account_number,
            'account_holder' => $request->account_holder,
            'instructions'   => $request->instructions,
            'is_active'      => $request->has('is_active'),
        ]);

        ActivityLog::create([
            'user_id' => Auth::id(),
            'action'  => 'Updated Payment Method: ' . $method->bank_name,
            'ip_address'   => request()->ip() ?? '127.0.0.1',
            'user_agent'   => request()->header('User-Agent'),
        ]);
        return redirect()->route('payment-methods.index')
            ->with('success', 'Payment method updated successfully.');
    }

    public function destroy($id)
    {
        $method = PaymentMethod::findOrFail($id);
        $method->delete();
        ActivityLog::create([
            'user_id' => Auth::id(),
            'action'  => 'Deleted Payment Method: ' . $method->bank_name,
            'ip_address'   => request()->ip() ?? '127.0.0.1',
            'user_agent'   => request()->header('User-Agent'),
        ]);
        return redirect()->route('payment-methods.index')
            ->with('success', 'Payment method deleted successfully.');
    }
}
