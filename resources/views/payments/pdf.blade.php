<!DOCTYPE html>
<html>
<head>
    <title>Receipt PDF</title>
</head>
<body style="font-family: Arial;">

    <h2>Gym Payment Receipt</h2>

    <hr>

    <p><strong>Invoice No:</strong> {{ $payment->invoice_no }}</p>
    <p><strong>Member:</strong> {{ $payment->member->name }}</p>
    <p><strong>Amount:</strong> ₹{{ $payment->amount }}</p>
    <p><strong>Date:</strong> {{ $payment->payment_date }}</p>
    <p><strong>Method:</strong> {{ $payment->payment_method }}</p>
    <p><strong>Status:</strong> {{ $payment->status ? 'Paid' : 'Pending' }}</p>

    <hr>

    <h3>Thank you for your payment!</h3>

</body>
</html>