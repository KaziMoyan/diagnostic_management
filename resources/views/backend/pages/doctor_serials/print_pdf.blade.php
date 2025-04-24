<!DOCTYPE html>
<html>
<head>
    <title>Doctor Serials</title>
    <style>
        body { font-family: DejaVu Sans, sans-serif; }
        table { width: 100%; border-collapse: collapse; }
        th, td { border: 1px solid #000; padding: 8px; text-align: center; }
    </style>
</head>
<body>
    <h2>Doctor Serials List</h2>
    <p>Reefer: {{ $reefer_id ?? 'All' }}</p>
    <p>Date: {{ $date ?? 'All' }}</p>
    
    <table>
        <thead>
            <tr>
                <th>#</th>
                <th>Doctor</th>
                <th>Date</th>
                <th>Patient Name</th>
                <th>Serial Number</th>
                <th>Status</th>
            </tr>
        </thead>
        <tbody>
            @foreach($serials as $key => $item)
                <tr>
                    <td>{{ $key + 1 }}</td>
                    <td>{{ $item->doctor->name ?? '-' }}</td>
                    <td>{{ \Carbon\Carbon::parse($item->date)->format('Y-m-d') }}</td>
                    <td>{{ $item->patient_name }}</td>
                    <td>{{ $item->serial_number }}</td>
                    <td>{{ $item->status }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>
</body>
</html>
