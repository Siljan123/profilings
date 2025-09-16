<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Residents Print</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 20px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }

        th,
        td {
            border: 1px solid #ddd;
            padding: 8px;
            text-align: center;
        }

        th {
            background: #f4f4f4;
        }

        .header {
            text-align: center;
            margin-bottom: 20px;
        }

        .print-btn {
            margin-bottom: 10px;
        }
    </style>
</head>

<body>
    <div class="header">
        <h2>Selected Residents</h2>
        <button onclick="window.print()" class="print-btn">🖨️ Print</button>
    </div>

    <table>
        <thead>
            <tr>
                <th>Name</th>
                <th>Alias</th>
                <th>Age</th>
                <th>Gender</th>
                <th>Civil Status</th>
                <th>Household</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($residents as $resident)
                <tr>
                    <td>{{ $resident->firstname }} {{ $resident->lastname }}</td>
                    <td>{{ $resident->alias }}</td>
                    <td>{{ $resident->age }}</td>
                    <td>{{ $resident->gender }}</td>
                    <td>{{ $resident->civil_status }}</td>
                    <td>{{ $resident->houseHold?->household_no }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>
</body>

</html>
