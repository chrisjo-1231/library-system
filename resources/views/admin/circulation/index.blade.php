@extends('admin.layout.app')

@section('content')

    <style>
        body {
            background: #f1f3f6;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }

        .circulation-container {
            padding: 2rem 1rem;
            max-width: 1000px;
            margin: 0 auto;
        }

        .circulation-card {
            background: #fff;
            border-radius: 1rem;
            padding: 2rem;
            box-shadow: 0 12px 28px rgba(0, 0, 0, 0.12);
            margin-bottom: 2rem;
        }

        .circulation-card h2 {
            color: #1e6fe0;
            font-weight: 700;
            margin-bottom: 1.5rem;
            text-align: center;
        }

        .btn-primary,
        .btn-warning {
            border-radius: 0.75rem;
            padding: 0.5rem 1rem;
            font-weight: 600;
            transition: 0.2s;
        }

        .btn-primary {
            background: #1e6fe0;
            color: white;
            border: none;
        }

        .btn-primary:hover {
            background: #155bb5;
        }

        .btn-warning {
            background: #ffc107;
            color: white;
            border: none;
        }

        .btn-warning:hover {
            background: #e0a800;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 1rem;
        }

        thead {
            background: #1e6fe0;
            color: white;
        }

        th,
        td {
            text-align: left;
            padding: 0.75rem 1rem;
            border-bottom: 1px solid #dee2e6;
        }

        tr:hover {
            background: #f0f4ff;
        }

        @media (max-width: 768px) {

            table,
            thead,
            tbody,
            th,
            td,
            tr {
                display: block;
            }

            thead tr {
                display: none;
            }

            tr {
                margin-bottom: 1rem;
                border: 1px solid #dee2e6;
                border-radius: 0.75rem;
                padding: 1rem;
            }

            td {
                padding: 0.5rem 0;
                border: none;
                position: relative;
            }

            td::before {
                content: attr(data-label);
                font-weight: 600;
                display: inline-block;
                width: 100px;
            }
        }
    </style>

    <div class="circulation-container">
        <div class="circulation-card">
            <h2>Circulation</h2>

            <a href="{{ route('admin.circulation.create') }}" class="btn btn-primary mb-3">
                <i class="bi bi-book"></i> Borrow Book
            </a>

            <table>
                <thead>
                    <tr>
                        <th>Book</th>
                        <th>Patron</th>
                        <th>Status</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($circulations as $c)
                        <tr>
                            <td data-label="Book">{{ $c->book ? $c->book->title : 'Book deleted' }}</td>
                            <td data-label="Patron">
                                {{ optional($c->patron)->first_name ?? '' }} {{ optional($c->patron)->last_name ?? '' }}
                            </td>
                            <td data-label="Status">{{ $c->status }}</td>
                            <td data-label="Action">
                                @if($c->status == 'Borrowed')
                                    <a href="{{ route('admin.circulation.return', $c->id) }}" class="btn btn-warning btn-sm">
                                        Return
                                    </a>
                                @endif
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>

@endsection