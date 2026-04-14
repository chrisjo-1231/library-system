<!DOCTYPE html>
<html>

<head>
    <title>Circulation Report</title>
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
    <h2>Library Circulation Report</h2>
    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Book</th>
                <th>Patron</th>
                <th>Borrow Date</th>
                <th>Return Date</th>
                <th>Status</th>
            </tr>
        </thead>
        <tbody>
            @foreach($circulations as $circulation)
                <tr>
                    <td>{{ $circulation->id }}</td>
                    <td>{{ $circulation->book->title ?? 'N/A' }}</td>
                    <td>{{ $circulation->patron->first_name ?? 'N/A' }} {{ $circulation->patron->last_name ?? 'N/A' }}</td>
                    <td>{{ $circulation->borrow_date }}</td>
                    <td>{{ $circulation->return_date ?? '-' }}</td>
                    <td>{{ $circulation->status }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>
</body>

</html>