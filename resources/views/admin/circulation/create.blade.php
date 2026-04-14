@extends('admin.layout.app')

@section('content')
    <div class="edit-container">
        <div class="card edit-card">
            <div class="card-header">
                <i class="bi bi-book"></i>
                <h4>Borrow Book</h4>
                <small>Select a book and patron</small>
            </div>

            <div class="card-body">
                <form method="POST" action="{{ route('admin.circulation.store') }}">
                    @csrf

                    {{-- BOOK --}}
                    <select name="book_id" class="form-control" required>
                        <option value="">-- Choose Book --</option>
                        @foreach($books as $book)
                            <option value="{{ $book->id }}">
                                {{ $book->title }} (Available: {{ $book->available_quantity }})
                            </option>
                        @endforeach
                    </select>

                    {{-- PATRON --}}
                    <select name="patron_id" class="form-control" required>
                        <option value="">-- Choose Patron --</option>
                        @foreach($patrons as $patron)
                            <option value="{{ $patron->id }}">
                                {{ $patron->first_name }} {{ $patron->last_name ?? '' }}
                            </option>
                        @endforeach
                    </select>

                    <button type="submit" class="btn-update mt-2">
                        <i class="bi bi-check-circle"></i> Borrow Book
                    </button>

                    <div class="text-center">
                        <a href="{{ route('admin.circulation.index') }}" class="back-link">
                            ← Back to Circulation
                        </a>
                    </div>

                </form>
            </div>
        </div>
    </div>

    <style>
        .edit-container {
            min-height: 80vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 1rem;
        }

        .edit-card {
            width: 100%;
            max-width: 450px;
            background: #fff;
            border-radius: 1rem;
            box-shadow: 0 12px 28px rgba(0, 0, 0, 0.12);
            overflow: hidden;
            transition: all 0.3s ease;
        }

        .edit-card:hover {
            transform: translateY(-3px);
            box-shadow: 0 16px 36px rgba(0, 0, 0, 0.18);
        }

        .edit-card .card-header {
            background: linear-gradient(90deg, #4f9cf9, #1e6fe0);
            color: white;
            padding: 2rem 1.5rem;
            text-align: center;
        }

        .edit-card .card-header i {
            font-size: 40px;
            margin-bottom: 0.5rem;
        }

        .edit-card h4 {
            margin: 0.5rem 0 0.25rem;
            font-weight: 700;
            font-size: 1.5rem;
        }

        .edit-card small {
            color: #cce0ff;
        }

        .card-body {
            padding: 2rem 1.5rem;
        }

        .form-control {
            width: 100%;
            padding: 0.75rem 1rem;
            border: 1px solid #d1d5db;
            border-radius: 0.75rem;
            margin-bottom: 1rem;
            font-size: 0.95rem;
        }

        .form-control:focus {
            outline: none;
            border-color: #1e6fe0;
            box-shadow: 0 0 0 2px rgba(31, 111, 224, 0.2);
        }

        .btn-update {
            width: 100%;
            background: #1e6fe0;
            color: #fff;
            font-weight: 600;
            padding: 0.75rem;
            border: none;
            border-radius: 0.75rem;
            font-size: 1rem;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 0.5rem;
            transition: background 0.2s, transform 0.2s;
        }

        .btn-update:hover {
            background: #155bb5;
            transform: translateY(-2px);
        }

        .back-link {
            display: inline-block;
            margin-top: 1rem;
            text-decoration: none;
            color: #6b7280;
            font-size: 0.9rem;
            transition: color 0.2s;
        }

        .back-link:hover {
            color: #1e6fe0;
        }
    </style>
@endsection