<!DOCTYPE html>
<html>

<head>
    <title>Catalog Report</title>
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
    <h2>Library Catalog Report</h2>
    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Barcode</th>
                <th>Category</th>
                <th>Title</th>
                <th>Author</th>
                <th>ISBN</th>
                <th>Published Year</th>


            </tr>
        </thead>
        <tbody>
            @foreach($books as $book)
                <tr>
                    <td>{{ $book->id }}</td>
                    <td>{{ $book->barcode }}</td>
                    <td>{{ $book->category }}</td>
                    <td>{{ $book->title }}</td>
                    <td>{{ $book->author }}</td>
                    <td>{{ $book->isbn }}</td>
                    <td>{{ $book->year_published ?? '-' }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>
</body>

</html>