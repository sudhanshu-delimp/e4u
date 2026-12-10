<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tax Invoice</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css">
    <link href="{{ asset('assets/dashboard/css/dk-style.css?v1.2') }}" rel="stylesheet">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@0,100;0,200;0,300;0,400;0,500;0,600;0,700;0,800;0,900;1,100;1,200;1,300;1,400;1,500;1,600;1,700;1,800;1,900" rel="stylesheet">
</head>

<body>
    <div id="invoiceModalContent">

        <style type="text/css">
            .e4u-invoice-wrap,
            .e4u-invoice-wrap table,
            .e4u-invoice-wrap td,
            .e4u-invoice-wrap th,
            .e4u-invoice-wrap div,
            .e4u-invoice-wrap span,
            .e4u-invoice-wrap p,
            .e4u-invoice-wrap strong,
            .e4u-invoice-wrap b,
            .e4u-invoice-wrap sup,
            .e4u-invoice-wrap a {
                font-family: Helvetica, Arial, sans-serif !important;
                -webkit-print-color-adjust: exact !important;
                print-color-adjust: exact !important;
                color-adjust: exact !important;
            }

            @page {
                size: A4 portrait;
                margin: 10mm;
            }

            @media print {

                html,
                body {
                    margin: 0 !important;
                    padding: 0 !important;
                    background-color: #ffffff !important;
                    width: 100% !important;
                    font-family: Helvetica, Arial, sans-serif !important;
                }

                .e4u-invoice-wrap {
                    width: 100% !important;
                    max-width: 100% !important;
                    margin: 0 !important;
                    padding: 0 !important;
                }

                .e4u-invoice-container {
                    width: 100% !important;
                    max-width: 100% !important;
                    border: 1px solid #cbd5e1 !important;
                    page-break-inside: avoid !important;
                    break-inside: avoid !important;
                }
            }
        </style>

        <div class="e4u-invoice-wrap" style="font-family: Helvetica, Arial, sans-serif; width: 700px; margin: 0 auto;">
            <table role="presentation" border="0" cellpadding="0" cellspacing="0" width="100%"
                style="font-family: Helvetica, Arial, sans-serif; border-collapse: collapse;">
                <tr>
                    <td align="center" style="border: 0px; padding: 0;">

                        <!-- Main Invoice Container -->
                        <table class="e4u-invoice-container" role="presentation" cellpadding="0" cellspacing="0"
                            width="100%"
                            style="background-color: #ffffff; border: 1px solid #cbd5e1; border-collapse: collapse; font-family: Helvetica, Arial, sans-serif; margin: 0 auto;">

                            <!-- Top Blue Header -->
                            <tr>
                                <td style="background-color: #003c3e; padding: 8px 18px; border: 0px;">
                                    <table role="presentation" border="0" cellpadding="0" cellspacing="0"
                                        width="100%">
                                        <tr>
                                            <td align="left" valign="middle" style="border: 0px; padding: 0;">
                                                <img src="https://staging.e4u.host.powerwebhosting.com.au/assets/images/escorts4u-logo.png"
                                                    alt="E4U Logo" width="95"
                                                    style="display: block; border: 0; outline: none; text-decoration: none; max-width: 95px; height: auto;" />
                                            </td>
                                            <td align="right" valign="middle"
                                                style="font-size: 18px; font-weight: 700; color: #ffffff; letter-spacing: 0.5px; text-transform: uppercase; border: 0px; padding: 0; text-align: right;">
                                                TAX INVOICE
                                            </td>
                                        </tr>
                                    </table>
                                </td>
                            </tr>

                            <!-- Main Header (Company Details + Stamp + Meta) -->
                            <tr>
                                <td
                                    style="padding: 18px 18px 14px 18px; border-top: 0px; border-left: 0px; border-right: 0px; border-bottom: 2px solid #e2e8f0;">
                                    <table role="presentation" border="0" cellpadding="0" cellspacing="0"
                                        width="100%">
                                        <tr>
                                            <!-- Company Details -->
                                            <td width="46%" valign="middle" align="left"
                                                style="border: 0px; padding: 0; font-size: 11px; line-height: 1.5; color: #53657d;">
                                                <div
                                                    style="font-size: 13.5px; font-weight: 700; color: #003c3e; margin-bottom: 3px;">
                                                    Agency Management (Australia) Pty Ltd
                                                </div>
                                                <div style="margin-bottom: 1px;"><strong
                                                        style="color: #003c3e;">B:</strong> 168 Guildford Road
                                                    Maylands WA 6051</div>
                                                <div style="margin-bottom: 1px;"><strong
                                                        style="color: #003c3e;">P:</strong> GPO Box T1756 Perth
                                                    WA 6845</div>
                                                <div>
                                                    <strong style="color: #003c3e;">T:</strong> 1300 700 444
                                                    &nbsp;|&nbsp;
                                                    <strong style="color: #003c3e;">E:</strong> <a
                                                        href="mailto:admin@agency,amagement.com.au"
                                                        style="color: #1a5ea9; text-decoration: none;">admin@agency,amagement.com.au</a><br />
                                                    <strong style="color: #003c3e;">W:</strong> <a
                                                        href="https://www.e4u.com.au" target="_blank"
                                                        style="color: #1a5ea9; text-decoration: none;">e4u.com.au</a>
                                                </div>
                                            </td>

                                            <!-- Invoice Meta -->
                                            <td width="34%" valign="middle" align="right"
                                                style="border: 0px; padding: 0; font-size: 11.5px; line-height: 1.5;">
                                                <table role="presentation" border="0" cellpadding="0"
                                                    cellspacing="0" align="right">
                                                    <tr>
                                                        <td align="right"
                                                            style="color: #53657d; border: 0px; font-weight: 700; padding: 2px 6px; white-space: nowrap;">
                                                            Invoice Date:</td>
                                                        <td align="right"
                                                            style="color: #003c3e; border: 0px; font-weight: 700; padding: 2px 0; white-space: nowrap;">
                                                            15-05-2025</td>
                                                    </tr>
                                                    <tr>
                                                        <td align="right"
                                                            style="color: #53657d; border: 0px; font-weight: 700; padding: 2px 6px; white-space: nowrap;">
                                                            Invoice No:</td>
                                                        <td align="right"
                                                            style="color: #003c3e; border: 0px; font-weight: 700; padding: 2px 0; white-space: nowrap;">
                                                            INV-001234</td>
                                                    </tr>
                                                    <tr>
                                                        <td align="right"
                                                            style="color: #53657d; border: 0px; font-weight: 700; padding: 2px 6px; white-space: nowrap;">
                                                            ABN:</td>
                                                        <td align="right"
                                                            style="color: #003c3e; border: 0px; font-weight: 700; padding: 2px 0; white-space: nowrap;">
                                                            74 682 550 670</td>
                                                    </tr>
                                                </table>
                                            </td>
                                        </tr>
                                    </table>
                                </td>
                            </tr>

                            <!-- Invoice Body Container -->
                            <tr>
                                <td style="padding: 16px 18px 20px 18px; border: 0px;">

                                    <!-- Metadata Table Section -->
                                    <table role="presentation" border="0" cellpadding="0" cellspacing="0"
                                        width="100%" style="margin-bottom: 14px;">
                                        <tr>
                                            <td width="40%" valign="bottom" align="left"
                                                style="border: 0px; padding: 0 0 2px 0; font-size: 12px; line-height: 1.6; color: #003c3e;">
                                                <div><strong>Blackbox Tech Pty Ltd</strong></div>
                                                <div>GPO Box T1756 Perth WA 6845</div>
                                            </td>
                                            <td width="60%" valign="bottom" align="right"
                                                style="border: 0px; padding: 0;">
                                                <table role="presentation" border="0" cellpadding="0"
                                                    cellspacing="0" width="100%"
                                                    style="border-collapse: collapse; border: 1px solid #cbd5e1; text-align: center;">
                                                    <thead>
                                                        <tr style="background-color: #003c3e;">

                                                            <th
                                                                style="padding: 5px; text-align: center; font-size: 10px; font-weight: 700; color: #ffffff; border: 1px solid #1e3a63;">
                                                                Currency</th>
                                                            <th
                                                                style="padding: 5px; text-align: center; font-size: 10px; font-weight: 700; color: #ffffff; border: 1px solid #1e3a63;">
                                                                Territory</th>
                                                            <th
                                                                style="padding: 5px; text-align: center; font-size: 10px; font-weight: 700; color: #ffffff; border: 1px solid #1e3a63;">
                                                                Member ID</th>
                                                        </tr>
                                                    </thead>
                                                    <tbody>
                                                        <tr style="background-color: #fafbfc;">
                                                            <td
                                                                style="padding: 5px; text-align: center; font-size: 11px; color: #132238; border: 1px solid #cbd5e1;">
                                                                AUS</td>
                                                            <td
                                                                style="padding: 5px; text-align: center; font-size: 11px; color: #132238; border: 1px solid #cbd5e1;">
                                                                WA</td>
                                                            <td
                                                                style="padding: 5px; text-align: center; font-size: 11px; color: #132238; border: 1px solid #cbd5e1;">
                                                                MEM-1042</td>
                                                        </tr>
                                                    </tbody>
                                                </table>
                                            </td>
                                        </tr>
                                    </table>

                                    <!-- Line Items Table (Total Width = 100%) -->
                                    <table role="presentation" border="0" cellpadding="0" cellspacing="0"
                                        width="100%"
                                        style="border-collapse: collapse; border: 1px solid #cbd5e1; width: 100%;">
                                        <thead>
                                            <tr style="background-color: #003c3e;">
                                                <th
                                                    style="padding: 8px 4px; font-size: 10.5px; font-weight: 700; color: #ffffff; border: 1px solid #1e3a63; text-align: center; width: 11%;">
                                                    Period Ending</th>
                                                <th
                                                    style="padding: 8px 6px; font-size: 10.5px; font-weight: 700; color: #ffffff; border: 1px solid #1e3a63; text-align: left; width: 33%;">
                                                    Description</th>
                                                <th
                                                    style="padding: 8px 4px; font-size: 10.5px; font-weight: 700; color: #ffffff; border: 1px solid #1e3a63; text-align: center; width: 18%;">
                                                    Agent Volume </th>
                                                <th
                                                    style="padding: 8px 4px; font-size: 10.5px; font-weight: 700; color: #ffffff; border: 1px solid #1e3a63; text-align: center; width: 7%;">
                                                    Rate<sup>(1)</sup></th>
                                                <th
                                                    style="padding: 8px 4px; font-size: 10.5px; font-weight: 700; color: #ffffff; border: 1px solid #1e3a63; text-align: center; width: 9%;">
                                                    GST</th>
                                                <th
                                                    style="padding: 8px 6px; font-size: 10.5px; font-weight: 700; color: #ffffff; border: 1px solid #1e3a63; text-align: right; width: 12%;">
                                                    Amount</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <!-- Static Line Item Row -->
                                            <tr style="background-color: #ffffff;">
                                                <td align="center" valign="top"
                                                    style="padding: 10px 4px; border: 1px solid #cbd5e1; font-size: 11px; text-align:center;">
                                                    15-05-2025</td>
                                                <td align="left" valign="top"
                                                    style="padding: 10px 6px; border: 1px solid #cbd5e1; font-size: 11px; line-height: 1.4; text-align:left;">
                                                    <strong>Gold profile</strong> listed in WA<br />
                                                    <span style="color: #53657d;">(Sophia Rose)</span>
                                                </td>

                                                <td align="right" valign="top"
                                                    style="padding: 10px 4px; border: 1px solid #cbd5e1; font-size: 11px; white-space: nowrap; text-align:center;">
                                                    $150.00</td>
                                                <td alicenter" valign="top"
                                                    style="padding: 10px 4px; border: 1px solid #cbd5e1; font-size: 11px; white-space: nowrap; text-align:center;">
                                                    $0.00</td>
                                                <td align="right" valign="top"
                                                    style="padding: 10px 4px; border: 1px solid #cbd5e1; font-size: 11px; white-space: nowrap; text-align:center;">
                                                    $15.00</td>
                                                <td align="right" valign="top"
                                                    style="padding: 10px 6px; border: 1px solid #cbd5e1; font-size: 11px; white-space: nowrap; text-align:right;">
                                                    $150.00</td>
                                            </tr>

                                            <!-- Subtotal Row -->
                                            <tr>
                                                <td colspan="3" rowspan="3" valign="top"
                                                    style="border: 1px solid #cbd5e1; padding: 12px; background-color: #ffffff;">
                                                    <table role="presentation" border="0" cellpadding="0"
                                                        cellspacing="0" width="100%">
                                                        <tr>
                                                            <td valign="top" style="border:0; padding:0px;">
                                                                <div
                                                                    style="max-width:270px; border: 1px dashed #22c55e; border-radius: 4px; padding: 6px 10px; font-size: 10px; color: #15803d; line-height: 1.4; background-color: #ffffff;">
                                                                    <strong
                                                                        style="display: block; font-size: 11px; margin-bottom: 2px;">Notes:</strong>
                                                                    1.Fee Rate pursuant to the Agent Management
                                                                    Agreement.
                                                                </div>
                                                            </td>
                                                        </tr>
                                                    </table>
                                                </td>
                                                <td colspan="2" align="center"
                                                    style="padding: 8px 6px; border: 1px solid #cbd5e1; font-size: 11px; font-weight: 700; color: #003c3e; background-color: #ffffff; text-align:center;">
                                                    Subtotal:</td>
                                                <td align="right"
                                                    style="padding: 8px 6px; border: 1px solid #cbd5e1; font-size: 11px; color: #132238; background-color: #ffffff; white-space: nowrap; text-align:right;">
                                                    $150.00</td>
                                            </tr>

                                            <!-- GST Row -->
                                            <tr>
                                                <td colspan="2" align="center"
                                                    style="padding: 8px 6px; border: 1px solid #cbd5e1; font-size: 11px; font-weight: 700; color: #003c3e; background-color: #ffffff; text-align:center;">
                                                    GST:</td>
                                                <td align="right"
                                                    style="padding: 8px 6px; border: 1px solid #cbd5e1; font-size: 11px; color: #132238; background-color: #ffffff; white-space: nowrap; text-align:right;">
                                                    $15.00</td>
                                            </tr>

                                            <!-- Balance Due Row -->
                                            <tr style="background-color: #fafbfc;">
                                                <td colspan="2" align="left"
                                                    style="padding: 9px 8px; border: 2px solid #003c3e; font-size: 12px; font-weight: 700; color: #003c3e; text-align:left;">
                                                    Balance Due:</td>
                                                <td align="right"
                                                    style="padding: 9px 6px; border: 2px solid #003c3e; font-size: 12px; font-weight: 700; color: #003c3e; white-space: nowrap; text-align:right;">
                                                    $165.00</td>
                                            </tr>
                                        </tbody>
                                    </table>
                                </td>
                            </tr>
                        </table>

                    </td>
                </tr>
            </table>
        </div>

    </div>
</body>

</html>