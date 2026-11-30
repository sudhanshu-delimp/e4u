<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Email Hosting Invoice</title>
    <style>
        body {
            font-family: DejaVu Sans, sans-serif;
            font-size: 12px;
            color: #333;
        }

        .header {
            text-align: center;
            margin-bottom: 25px;
        }

        .invoice-title {
            font-size: 24px;
            font-weight: bold;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }

        th, td {
            padding: 10px;
            border: 1px solid #ddd;
        }

        th {
            background: #f4f4f4;
            text-align: left;
        }

        .right {
            text-align: right;
        }

        .total {
            font-weight: bold;
            background: #f4f4f4;
        }

        .footer {
            margin-top: 30px;
            text-align: center;
        }
    </style>
</head>
<body>

    <div class="header">
        <div class="invoice-title">INVOICE</div>
        <p>Email Hosting Service</p>
    </div>

    <table>
        <tr>
            <td><strong>Invoice No:</strong></td>
            <td>{{ $paymentHistory->ref_no  ?? '-' }}</td>
        </tr>
        <tr>
            <td><strong>Transaction ID:</strong></td>
            <td>{{ $paymentHistory->transaction_id ?? '-' }}</td>
        </tr>
        <tr>
            <td><strong>Invoice Date:</strong></td>
            <td>{{ $paymentDate }}</td>
        </tr>
        <tr>
            <td><strong>Member ID:</strong></td>
            <td>{{ $user->member_id ?? '-' }}</td>
        </tr>
       
    </table>

    <table>
        <thead>
            <tr>
                <th>Description</th>
                <th>Duration</th>
                <th class="right">Amount</th>
            </tr>
        </thead>
        <tbody>
            <tr>
                <td>{{ $metadata['service'] ?? 'Email Hosting' }}</td>
                <td>{{ $metadata['period_required'] ?? 0 }} months</td>
                <td class="right">
                    ${{ number_format((float) ($metadata['amount'] ?? 0), 2) }}
                </td>
            </tr>
        </tbody>
    </table>

    <table>
        <tr>
            <td>Subtotal</td>
            <td class="right">
                ${{ number_format((float) ($metadata['amount'] ?? 0), 2) }}
            </td>
        </tr>
        <tr>
            <td>GST</td>
            <td class="right">
                ${{ number_format((float) ($metadata['gst_amount'] ?? 0), 2) }}
            </td>
        </tr>
        <tr>
            <td>Wallet Amount</td>
            <td class="right">
                ${{ number_format((float) ($metadata['wallet_amount'] ?? 0), 2) }}
            </td>
        </tr>
        <tr class="total">
            <td>Total Paid</td>
            <td class="right">
                ${{ number_format((float) ($metadata['paid_amount'] ?? 0), 2) }}
                {{ $metadata['currency'] ?? 'AUD' }}
            </td>
        </tr>
    </table>

    <p><strong>Payment Status:</strong> PAID</p>

    <div class="footer">
        <p>Thank you for your payment.</p>
    </div>

</body>
</html>
