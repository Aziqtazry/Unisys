<!DOCTYPE html>
<html>
<head>
<meta charset="utf-8">
<style>
    * { margin: 0; padding: 0; box-sizing: border-box; }
    body { font-family: DejaVu Sans, Arial, sans-serif; color: #111827; }
    .header { background: #4f46e5; color: #fff; padding: 28px; text-align: center; }
    .header h1 { font-size: 20px; margin-bottom: 4px; }
    .header p { font-size: 12px; opacity: 0.85; }
    .paid-badge { display: inline-block; margin-top: 10px; background: #6366f1; padding: 5px 18px; border-radius: 16px; font-size: 12px; font-weight: 600; }
    .body { padding: 24px 28px; }
    table.details { width: 100%; border-collapse: collapse; }
    table.details td { padding: 8px 0; border-bottom: 1px solid #f0f0f0; font-size: 13px; vertical-align: top; }
    table.details td.label { color: #6b7280; width: 40%; }
    table.details td.value { font-weight: 600; text-align: right; width: 60%; }
    .amount-section { background: #f0fdf4; padding: 20px 28px; border-top: 2px solid #bbf7d0; }
    table.amount { width: 100%; border-collapse: collapse; }
    table.amount td { font-size: 18px; font-weight: 700; padding: 0; }
    table.amount td.label { color: #166534; text-align: left; }
    table.amount td.value { color: #15803d; text-align: right; }
    .footer { padding: 16px 28px; text-align: center; font-size: 11px; color: #9ca3af; border-top: 1px solid #f0f0f0; }
</style>
</head>
<body>
    <div class="header">
        <h1>{{ $institution }}</h1>
        <p>Payment Receipt</p>
        <div class="paid-badge">Payment Successful</div>
    </div>
    <div class="body">
        <table class="details">
            <tr><td class="label">Receipt No</td><td class="value">{{ $transactionId }}</td></tr>
            <tr><td class="label">Reference No</td><td class="value">{{ $payable->ref_no }}</td></tr>
            <tr><td class="label">Student Name</td><td class="value">{{ $payable->student_name }}</td></tr>
            <tr><td class="label">Matric Number</td><td class="value">{{ $payable->matric_no }}</td></tr>
            <tr><td class="label">Category</td><td class="value">{{ $payable->category }}</td></tr>
            <tr><td class="label">Description</td><td class="value">{{ $payable->title }}</td></tr>
            <tr><td class="label">Date Paid</td><td class="value">{{ $paidAt }}</td></tr>
            <tr><td class="label">Bill Code</td><td class="value">{{ $payable->bill_code }}</td></tr>
        </table>
    </div>
    <div class="amount-section">
        <table class="amount">
            <tr>
                <td class="label">Amount Paid</td>
                <td class="value">RM {{ $amount }}</td>
            </tr>
        </table>
    </div>
    <div class="footer">
        This is a computer-generated receipt. No signature required.<br>
        For inquiries, please contact the Student Affairs office.
    </div>
</body>
</html>
