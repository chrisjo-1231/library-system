<!DOCTYPE html>
<html>

<head>
    <title>Patrons Report</title>
    <style>
        table {
            width: 100%;
            border-collapse: collapse;
        }

        th,
        td {
            border: 1px solid #000;
            padding: 5px;
            text-align: left;
        }

        th {
            background-color: #f2f2f2;
        }
    </style>
</head>

<body>
    <h2>Library Patrons Report</h2>
    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Name</th>
                <th>Email</th>
                <th>Grade & Section</th>
                <th>Joined At</th>
            </tr>
        </thead>
        <tbody>
            @foreach($patrons as $patron)
                <tr>
                    <td>{{ $patron->id }}</td>
                    <td>{{ $patron->first_name ?? 'N/A' }} {{ $patron->last_name ?? 'N/A' }}</td>
                    <td>{{ $patron->email }}</td>
                    <td>{{ $patron->grade ?? '-' }} {{ $patron->section ?? '-' }}</td>
                    <td>{{ $patron->created_at->format('Y-m-d') }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>
</body>

</html>