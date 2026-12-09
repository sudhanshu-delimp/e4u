<!DOCTYPE html>
<html>

<head>
    <meta charset="UTF-8">
    <title>Viewer Template Details</title>

    <style>
        body {
            font-family: DejaVu Sans, sans-serif;
            font-size: 12px;
            color: #333;
            margin: 30px;
        }

        .header {
            text-align: center;
            margin-bottom: 30px;
            border-bottom: 2px solid #333;
            padding-bottom: 15px;
        }

        .header h2 {
            margin: 0;
        }

        .details {
            width: 100%;
            border-collapse: collapse;
        }

        .details th,
        .details td {
            border: 1px solid #ddd;
            padding: 12px;
            text-align: left;
            vertical-align: top;
        }

        .details th {
            width: 25%;
            background: #f2f2f2;
        }

        .message {
            white-space: pre-wrap;
            word-wrap: break-word;
        }

        .footer {
            margin-top: 30px;
            text-align: center;
            font-size: 10px;
            color: #777;
        }
    </style>
</head>

<body>

    <div class="header">
        <h2>Viewer Template Details</h2>
    </div>

    <table class="details">
        <tr>
            <th>Identifier</th>
            <td>{{ $template->identifier }}</td>
        </tr>

        <tr>
            <th>Title</th>
            <td>{{ $template->title }}</td>
        </tr>

        <tr>
            <th>Message</th>
            <td class="message">{{ $template->text }}</td>
        </tr>

        <tr>
            <th>Status</th>
            <td>  {{ ucfirst($template->status === 'suspend' ? 'suspended' : $template->status) }}</td>
        </tr>
    </table>

    <div class="footer">
        Generated on {{ now()->format('d-m-Y h:i A') }}
    </div>

</body>

</html>
