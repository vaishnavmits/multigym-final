<?php

namespace App\Http\Controllers;

use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Support\Str;
use App\Models\Payment;
use App\Models\Member;
use Illuminate\Http\Request;
use Carbon\Carbon;

class PaymentController extends Controller
{
    public function index()
    {
        $user = auth()->user();

        if (in_array($user->role, ['admin', 'super_admin'])) {
            $payments = Payment::with('member')->latest()->get();
        } else {
            // Only show payments for members in the current user's gym
            $payments = Payment::where('gym_id', $user->gym_id)->with('member')->latest()->get();
        }

        return view('payments.index', compact('payments'));
    }

    public function create()
    {
        $user = auth()->user();

        if (in_array($user->role, ['admin', 'super_admin'])) {
            $members = Member::with('membership')->get();
        } else {
            // Only show members from the current user's gym
            $members = Member::with('membership')->where('gym_id', $user->gym_id)->get();
        }

        return view('payments.create', compact('members'));
    }

    /*
    |-------------------------
    | STORE PAYMENT
    |-------------------------
    */
    public function store(Request $request)
    {
        $request->validate([
            'member_id' => 'required|exists:members,id',
            'amount' => 'required|numeric|min:0',
            'payment_date' => 'required|date',
            'payment_method' => 'required',
            'status' => 'required|in:0,1',
        ]);

        $member = Member::with('membership')->findOrFail($request->member_id);

        $duration = $member->membership->duration ?? 0;

        if (!$duration) {
            return back()->with('error', 'Membership duration not found.');
        }

        $today = Carbon::today();

        $baseDate = ($member->expiry_date && Carbon::parse($member->expiry_date)->gt($today))
            ? Carbon::parse($member->expiry_date)
            : $today;

        $newExpiry = $baseDate->copy()->addDays($duration);

        // update member
        $member->update([
            'expiry_date' => $newExpiry,
            'status' => 1,
        ]);

        // invoice number
        $invoiceNo = 'INV-' . now()->format('YmdHis') . '-' . strtoupper(Str::random(5));

        // save payment
        $payment = Payment::create([
            'invoice_no' => $invoiceNo,
            'gym_id' => $member->gym_id,
            'member_id' => $member->id,
            'amount' => $request->amount,
            'payment_date' => $request->payment_date,
            'payment_method' => $request->payment_method,
            'status' => (int) $request->status,
        ]);

        return redirect()
            ->route('payments.show', $payment->id)
            ->with('success', 'Payment successful & invoice generated');
    }

    /*
    |-------------------------
    | SHOW
    |-------------------------
    */
    public function show($id)
    {
        $user = auth()->user();
        $payment = Payment::with('member')->findOrFail($id);

        // Check if user has access to this payment
        if (!in_array($user->role, ['admin', 'super_admin']) && $payment->gym_id !== $user->gym_id) {
            return redirect()->route('payments.index')->with('error', 'Unauthorized access');
        }

        return view('payments.show', compact('payment'));
    }

    /*
    |-------------------------
    | PDF DOWNLOAD
    |-------------------------
    */
    public function downloadPdf($id)
    {
        $user = auth()->user();
        $payment = Payment::with('member')->findOrFail($id);

        // Check if user has access to this payment
        if (!in_array($user->role, ['admin', 'super_admin']) && $payment->gym_id !== $user->gym_id) {
            return redirect()->route('payments.index')->with('error', 'Unauthorized access');
        }

        $pdf = Pdf::loadView('payments.receipt_pdf', compact('payment'));

        return $pdf->download('receipt-' . $payment->id . '.pdf');
    }

    /*
    |-------------------------
    | WHATSAPP SHARE
    |-------------------------
    */
    public function whatsapp($id)
    {
        $user = auth()->user();
        $payment = Payment::with('member')->findOrFail($id);

        // Check if user has access to this payment
        if (!in_array($user->role, ['admin', 'super_admin']) && $payment->gym_id !== $user->gym_id) {
            return redirect()->route('payments.index')->with('error', 'Unauthorized access');
        }

        $phone = $payment->member->phone;

        // ensure country code (basic fix)
        if (!str_starts_with($phone, '91')) {
            $phone = '91' . $phone;
        }

        $message =
            "Payment Receipt\n"
            . "Member: " . $payment->member->name . "\n"
            . "Amount: Rs " . $payment->amount . "\n"
            . "Date: " . $payment->payment_date . "\n"
            . "Status: " . ($payment->status ? 'Paid' : 'Pending');

        return redirect("https://wa.me/$phone?text=" . urlencode($message));
    }

    public function edit($id)
    {
        $user = auth()->user();
        $payment = Payment::findOrFail($id);

        // Check if user has access to this payment
        if (!in_array($user->role, ['admin', 'super_admin']) && $payment->gym_id !== $user->gym_id) {
            return redirect()->route('payments.index')->with('error', 'Unauthorized access');
        }

        if (in_array($user->role, ['admin', 'super_admin'])) {
            $members = Member::with('membership')->get();
        } else {
            $members = Member::with('membership')->where('gym_id', $user->gym_id)->get();
        }

        return view('payments.edit', compact('payment', 'members'));
    }

    public function update(Request $request, $id)
    {
        $user = auth()->user();
        $payment = Payment::findOrFail($id);
        $member = Member::findOrFail($request->member_id);

        // Check if user has access to this payment and member
        if (!in_array($user->role, ['admin', 'super_admin']) && $payment->gym_id !== $user->gym_id) {
            return redirect()->route('payments.index')->with('error', 'Unauthorized access');
        }

        if (!in_array($user->role, ['admin', 'super_admin']) && $member->gym_id !== $user->gym_id) {
            return redirect()->route('payments.index')->with('error', 'Unauthorized access');
        }

        $payment->update([
            'gym_id' => $member->gym_id,
            'member_id' => $member->id,
            'amount' => $request->amount,
            'payment_date' => $request->payment_date,
            'payment_method' => $request->payment_method,
            'status' => (int) $request->status,
        ]);

        return redirect()->route('payments.index')
            ->with('success', 'Payment updated successfully');
    }

    public function destroy($id)
    {
        $user = auth()->user();
        $payment = Payment::findOrFail($id);

        // Check if user has access to this payment
        if (!in_array($user->role, ['admin', 'super_admin']) && $payment->gym_id !== $user->gym_id) {
            return redirect()->route('payments.index')->with('error', 'Unauthorized access');
        }

        $payment->delete();

        return redirect()->route('payments.index')
            ->with('success', 'Payment deleted successfully');
    }
}
