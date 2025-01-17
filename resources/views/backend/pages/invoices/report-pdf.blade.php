<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title> Lab report</title>

</head>
<body>
<div class="header" style="display: table; width: 100%; border-bottom: 2px solid black; padding-bottom: 10px; background-color: #2c8eb4;border-bottom: 2px solid red;">
    <div style="display: table-cell; width: 30%; vertical-align: middle;">
        <img src="{{ public_path('images/'.\App\Models\Setting::get('logo')) }}" alt="Logo" style="height: 80px;">
    </div>
    <div style="display: table-cell; width: 70%; text-align: left; vertical-align: middle; color:#fff;">
        <h1 style="margin: 0; font-size: 20px; ">{{ \App\Models\Setting::get('company_name') }}</h1>
        <p style="margin: 0; font-size: 12px; ">{{ \App\Models\Setting::get('address') }}</p>
        <p style="margin: 0; font-size: 12px; ">Mobile: {{ \App\Models\Setting::get('phone_one') }}, {{ \App\Models\Setting::get('phone_two') }}</p>
        <p style="margin: 0; font-size: 12px; ">Email: {{ \App\Models\Setting::get('email') }}</p>
    </div>
</div>
<hr style="background-color: black; margin-top: 2px;">

<style>
    .table {
        font-family: arial, sans-serif;
        border-collapse: collapse;
        width: 100%;
    }

    td, th {
        border: 1px solid #434343;
        text-align: left;
        padding: 3px;
    }
</style>

<table class="table" style="margin: 20px 0px;">
    <tr>
        <th>ID no: {{ $invoice->invoice->invoice_number }}</th>
        <th>Date: {{ $invoice->invoice->created_at }}</th>
    </tr>
    <tr>
        <th>Patient name: {{ $invoice->invoice->patient_name }}</th>
        <th>Age: {{ $invoice->invoice->patient_age }}</th>
    </tr>
    <tr>
        <th>Reffd by Dr/Prof: {{ $invoice->invoice->reeferDr->name ?? 'n/a' }}</th>
        <th>Sex: {{ $invoice->invoice->patient_gender ?? 'N/A'}}</th>
    </tr>
    <tr>
        <th>Specimen</th>
        <th>{{ $invoice->product->name ?? 'N/A'}}</th>
    </tr>
</table>
{!! $invoice->test_report !!}
<br>
<hr>
{!! \App\Models\Setting::get('footer_test_report') !!}

<div class="footer">
    <div class="footer-card">
        <h4>Create By</h4>
        <h4>Dipta Dey</h4>
        <p>Designation</p>
    </div>

    <div class="footer-card">
        <h4>Create By</h4>
        <h4>Dipta Dey</h4>
        <p>Designation</p>
    </div>

    <div class="footer-card">
        <h4>Create By</h4>
        <h4>Dipta Dey</h4>
        <p>Designation</p>
    </div>

    <style>
        .footer{
            width: 100%;
        }
        .footer-card{
            margin: 0 auto;
            float: left;
            margin-right: 32%;
            margin-top: 20px;
        }
    </style>
</div>
</body>
</html>

