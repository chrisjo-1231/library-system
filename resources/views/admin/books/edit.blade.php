@extends('admin.layout.app')

@section('content')

    <style>
        .koha-header {
            background: #2f5d8c;
            color: white;
            padding: 15px;
            border-radius: 5px;
            margin-bottom: 15px;
        }

        .koha-header h2 {
            margin: 0;
        }

        .koha-card {
            background: white;
            padding: 20px;
            border-radius: 5px;
            box-shadow: 0 2px 6px rgba(0, 0, 0, 0.1);
            max-width: 600px;
            margin-top: 10px;
        }

        .koha-label {
            font-weight: 600;
            margin-top: 10px;
        }

        .koha-input {
            width: 100%;
            padding: 8px;
            border: 1px solid #ccc;
            border-radius: 4px;
            margin-top: 5px;
        }

        .koha-btn {
            background: #f0ad4e;
            color: white;
            border: none;
            padding: 10px 15px;
            border-radius: 4px;
            margin-top: 15px;
            cursor: pointer;
        }

        .koha-btn:hover {
            background: #ec971f;
        }

        .koha-back {
            display: inline-block;
            margin-bottom: 10px;
            text-decoration: none;
            color: #2f5d8c;
        }
    </style>

    <div class="koha-header">
        <h2>Edit Book Record</h2>
    </div>

    <a href="{{ route('admin.books.index') }}" class="koha-back">
        ← Back to Book List
    </a>

    <div class="koha-card">

        <form method="POST" action="{{ route('admin.books.update', $book->id) }}">
            @csrf
            @method('PUT')

            <div class="form-group">
                <label class="koha-label">ISBN</label>
                <input type="text" name="isbn" class="koha-input" value="{{ old('isbn', $book->isbn) }}">
                @error('isbn')
                    <small style="color:red">{{ $message }}</small>
                @enderror
            </div>

            <div class="form-group">
                <label class="koha-label">Title</label>
                <input type="text" name="title" class="koha-input" value="{{ old('title', $book->title) }}">
                @error('title')
                    <small style="color:red">{{ $message }}</small>
                @enderror
            </div>

            <div class="form-group">
                <label class="koha-label">Author</label>
                <input type="text" name="author" class="koha-input" value="{{ old('author', $book->author) }}">
                @error('author')
                    <small style="color:red">{{ $message }}</small>
                @enderror
            </div>

            <div class="form-group">
                <label class="koha-label">Quantity</label>
                <input type="number" name="quantity" class="koha-input"
                    value="{{ old('quantity', $book->available_quantity) }}">
                @error('quantity')
                    <small style="color:red">{{ $message }}</small>
                @enderror
            </div>

            <button type="submit" class="koha-btn">
                Update Book
            </button>

        </form>
    </div>

@endsection