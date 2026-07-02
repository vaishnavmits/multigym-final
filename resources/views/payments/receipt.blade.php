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
        $payments = Payment::with('member')
            ->latest()
            ->get();

        return view('payments.index', compact('payments'));
    }

    public function create()
    {
        $members = Member::with('membership')->get();
        return view('payments.create', compact('members'));
    }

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

        if ($duration <= 0) {
            return back()->with('error', 'Membership duration not found.');
        }

        $today = Carbon::today();

        $baseDate = ($member->expiry_date && Carbon::parse($member->expiry_date)->gt($today))
            ? Carbon::parse($member->expiry_date)
            : $today;

        $newExpiry = $baseDate->copy()->addDays($duration);

        $member->update([
            'expiry_date' => $newExpiry,
            'status' => 1,
        ]);

        $invoiceNo = 'INV-' . now()->format('YmdHis') . '-' . strtoupper(Str::random(5));

        $payment = Payment::create([
            'invoice_no' => $invoiceNo,
            'gym_id' => $member->gym_id,
            'member_id' => $member->id,
            'amount' => $request->amount,
            'payment_date' => $request->payment_date,
            'payment_method' => $request->payment_method,
            'status' => (int) $request->status,
        ]);

        return redirect()->route('payments.show', $payment->id);
    }

    public function show($id)
    {
        $payment = Payment::with('member')->findOrFail($id);

        return view('payments.show', compact('payment'));
    }

    /* =========================
       PDF DOWNLOAD
    ========================= */
    public function downloadPdf($id)
    {
        $payment = Payment::with('member')->findOrFail($id);

        $pdf = Pdf::loadView('payments.pdf', compact('payment'));

        return $pdf->download('receipt-' . $payment->invoice_no . '.pdf');
    }

    /* =========================
       WHATSAPP RECEIPT
    ========================= */
    public function whatsapp($id)
    {
        $payment = Payment::with('member')->findOrFail($id);

        $phone = $payment->member->phone ?? '91XXXXXXXXXX';

        $message =
            "Payment Receipt\n"
            . "Invoice: {$payment->invoice_no}\n"
            . "Member: {$payment->member->name}\n"
            . "Amount: Rs {$payment->amount}\n"
            . "Date: {$payment->payment_date}\n"
            . "Status: " . ($payment->status ? 'Paid' : 'Pending');

        $url = "https://wa.me/{$phone}?text=" . urlencode($message);

        return redirect($url);
    }

    public function update(Request $request, $id)
    {
        $payment = Payment::findOrFail($id);
        $member = Member::findOrFail($request->member_id);

        $payment->update([
            'gym_id' => $member->gym_id,
            'member_id' => $member->id,
            'amount' => $request->amount,
            'payment_date' => $request->payment_date,
            'payment_method' => $request->payment_method,
            'status' => (int) $request->status,
        ]);

        return redirect()->route('payments.index');
    }

    public function destroy($id)
    {
        Payment::findOrFail($id)->delete();

        return redirect()->route('payments.index');
    }
}