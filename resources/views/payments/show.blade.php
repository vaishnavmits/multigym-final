<!DOCTYPE html>
<html>
<head>
    <title>Payment Receipt</title>
</head>
<body style="font-family: Arial; padding:20px;">

    <h2>Gym Payment Receipt</h2>

    <hr>

    <p><strong>Invoice No:</strong> {{ $payment->invoice_no }}</p>
    <p><strong>Member:</strong> {{ $payment->member->name }}</p>
    <p><strong>Amount:</strong> ₹{{ $payment->amount }}</p>
    <p><strong>Date:</strong> {{ $payment->payment_date }}</p>
    <p><strong>Method:</strong> {{ $payment->payment_method }}</p>

    <p>
        <strong>Status:</strong>
        {{ $payment->status ? 'Paid' : 'Pending' }}
    </p>

    <hr>

    <a href="{{ route('payments.pdf', $payment->id) }}">
        📄 Download PDF
    </a>

    <br><br>

    <a href="{{ route('payments.whatsapp', $payment->id) }}">
        📱 Send WhatsApp
    </a>

</body>
</html>