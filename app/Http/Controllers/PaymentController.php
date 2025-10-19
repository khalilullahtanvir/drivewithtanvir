<?php
namespace App\Http\Controllers;

use App\Models\Payment;
use App\Models\Enrollment;
use Illuminate\Http\Request;



class PaymentController extends Controller
{
    public function index()
    {
      $payments = Payment::with(['enrollment.student', 'enrollment.course'])->latest()->get();

        return view('backend.payment.index', compact('payments'));
    }

    public function create()
    {
        $enrollments = Enrollment::all();
        return view('backend.payment.create', compact('enrollments'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'enrollment_id' => 'required',
            'amount' => 'required|numeric',
            'method' => 'required',
            'payment_date' => 'required|date',
            'status' => 'required',
        ]);

        Payment::create($request->all());

        return redirect()->route('payment.index')->with('success', 'Payment added successfully!');
    }

    public function edit(Payment $payment)
    {
        $enrollments = Enrollment::all();
        return view('backend.payment.edit', compact('payment', 'enrollments'));
    }

    public function update(Request $request, Payment $payment)
    {
        $payment->update($request->all());
        return redirect()->route('payment.index')->with('success', 'Payment updated successfully!');
    }

    public function destroy(Payment $payment)
    {
        $payment->delete();
        return redirect()->route('payment.index')->with('success', 'Payment deleted successfully!');
    }
}
