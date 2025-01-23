<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title> Lab report</title>

</head>
<body>

<style>
    body {
        margin: 0;
        padding: 0;
        font-family: Arial, sans-serif;
        line-height: 1.5;
    }

    .table-patient {
        font-family: arial, sans-serif;
        border-collapse: collapse;
        width: 100%;
    }

    .table-patient td, th {
        border: 1px solid #434343;
        text-align: left;
        padding: 2px;
    }

     .footer{
         width: 100%;
     }
    .footer-card{
        margin: 0 auto;
        float: left;
        margin-right: 32%;
        margin-top: 20px;

    }

    @media print {
        body {
            margin: 0;
        }

        .page {
            height: 800px;
            width: 100%;
            overflow: hidden;
            page-break-after: always; /* Forces a page break after each .page */
        }
    }

    /* Default content behavior */
    .page {
        max-height: 800px;
        width: 100%;
        overflow: hidden;
    }

</style>
<div class="page">
<table class="table-patient" style="margin-top: 125px;">">
    <tr>
        <th>ID no: {{ $invoice->invoice->invoice_number }}</th>
        <th>Date: {{ $invoice->invoice->created_at }}</th>
    </tr>
    <tr>
        <th>Patient name: {{ $invoice->invoice->patient_name }}</th>
        <th>Age: {{ $invoice->invoice->patient_age_year ?? 0 }}</th>
    </tr>
    <tr>
        <th>Reffd by Dr/Prof: {{ $invoice->invoice->reeferDr->name ?? 'n/a' }}</th>
        <th>Sex: {{ $invoice->invoice->invoice->patient_gender ?? 'N/A'}}</th>
    </tr>
    <tr>
        <th>Specimen</th>
        <th>{{ $invoice->product->name ?? 'N/A'}}</th>
    </tr>
</table>

<br>
<div class="report-data">
    {!! $invoice->test_report !!}
</div>
<hr>
{!! \App\Models\Setting::get('footer_test_report') !!}
</div>
</body>
</html>

