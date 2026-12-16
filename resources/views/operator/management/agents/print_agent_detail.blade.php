<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <title>View Agent Detail</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css">
    <link href="{{ asset('assets/dashboard/css/dk-style.css?v1.2') }}" rel="stylesheet">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link
        href="https://fonts.googleapis.com/css2?family=Poppins:wght@0,100;0,200;0,300;0,400;0,500;0,600;0,700;0,800;0,900;1,100;1,200;1,300;1,400;1,500;1,600;1,700;1,800;1,900"
        rel="stylesheet">
    <style>
        @media print {

            body,
            table,
            table th,
            table td,
            table th *,
            table td * {
                font-family: "Poppins", sans-serif;
                border-top: 0px;
                border-bottom: 0px;
            }
        }

        table th,
        table td {
            font-family: "Poppins", sans-serif;
        }

        .heading {
            display: block;
            font-size: 1rem;
            font-weight: 500;
            line-height: 1px;
        }

        @page {
            size: A4;
        }

        h2 {
            font-size: 18px;
            font-weight: bold;
        }

        h6 {
            font-size: 16px;
            color: #333 !important;
        }

        .table td {
            vertical-align: middle;
        }

        table td {
            padding: .45rem .70rem .55rem !important;
            color: #333 !important;
            font-size: 14px;
        }

        table th {
            padding: .45rem .70rem .55rem !important;
            font-size: 14px;
            font-weight: 500;
            vertical-align: middle;
            font-family: "Poppins", sans-serif;
        }

        .font-weight-bold {
            color: #fff !important;
            border-right: 0.5px solid #fff !important;
        }
        .text-blue-primary{color: #003c3e; font-size: 18px;}
    </style>
</head>

<body style="margin:0;width:100%">

    <table style="border:none;width: 100%;">
        <tr>
            <td style="border:none;width: 100%;">
                @include('operator.management.agents.partial-view-agent', ['agent'=>$agent, 'showAgentPrintForm' => true])
            </td>
        </tr>
    </table>
</body>
</html>
