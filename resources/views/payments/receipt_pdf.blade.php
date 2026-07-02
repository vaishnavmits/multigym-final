<!DOCTYPE html>
<html>
<head>
    <title>Receipt</title>
</head>
<body>

<h1>Payment Receipt</h1>

<p><strong>Member:</strong> {{ $payment->member->name ?? '' }}</p>
<p><strong>Amount:</strong> {{ $payment->amount }}</p>
<p><strong>Date:</strong> {{ $payment->payment_date }}</p>
<p><strong>Status:</strong> {{ $payment->status ? 'Paid' : 'Pending' }}</p>

</body>
</html>