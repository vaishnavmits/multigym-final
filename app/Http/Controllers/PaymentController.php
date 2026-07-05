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
    public function __construct()
    {
        $this->authorizeResource(\App\Models\Payment::class, 'payment');
    }
    public function index()
    {
        $payments = Payment::with('member')->latest()->get();

        return view('payments.index', compact('payments'));
    }

    public function create()
    {
        $this->authorize('create', \App\Models\Payment::class);

        $members = Member::with('membership')->get();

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

        $this->authorize('create', \App\Models\Payment::class);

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
        $payment = Payment::with('member')->findOrFail($id);

        $this->authorize('view', $payment);

        return view('payments.show', compact('payment'));
    }

    /*
    |-------------------------
    | PDF DOWNLOAD
    |-------------------------
    */
    public function downloadPdf($id)
    {
        $payment = Payment::with('member')->findOrFail($id);

        $this->authorize('view', $payment);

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
        $payment = Payment::with('member')->findOrFail($id);

        $this->authorize('view', $payment);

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
        $payment = Payment::findOrFail($id);

        $this->authorize('view', $payment);

        $members = Member::with('membership')->get();

        return view('payments.edit', compact('payment', 'members'));
    }

    public function update(Request $request, $id)
    {

        $payment = Payment::findOrFail($id);

        $this->authorize('update', $payment);

        $member = Member::findOrFail($request->member_id);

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
        $payment = Payment::findOrFail($id);

        $this->authorize('delete', $payment);

        $payment->delete();

        return redirect()->route('payments.index')
            ->with('success', 'Payment deleted successfully');
    }
}
