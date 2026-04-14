@extends('admin.layout.app')

@section('content')

    <style>
        body {
            background: #f1f3f6;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }

        .form-container {
            min-height: 90vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 1rem;
        }

        .form-card {
            width: 100%;
            max-width: 600px;
            background: #fff;
            border-radius: 1rem;
            box-shadow: 0 12px 28px rgba(0, 0, 0, 0.12);
            overflow: hidden;
            transition: all 0.3s ease;
            padding: 2rem 1.5rem;
        }

        .form-card:hover {
            transform: translateY(-3px);
            box-shadow: 0 16px 36px rgba(0, 0, 0, 0.18);
        }

        .form-card h2 {
            text-align: center;
            margin-bottom: 1.5rem;
            font-size: 1.75rem;
            font-weight: 700;
            color: #1e6fe0;
        }

        .form-group {
            margin-bottom: 1rem;
            text-align: center;
        }

        .form-group label {
            display: block;
            font-weight: 600;
            margin-bottom: 0.5rem;
            color: #333;
        }

        .form-group input,
        .form-group select,
        .form-group textarea {
            width: 80%;
            /* Shorter width */
            max-width: 400px;
            /* Cap maximum width */
            padding: 0.75rem 1rem;
            border: 1px solid #ccc;
            border-radius: 0.75rem;
            font-size: 0.95rem;
            transition: border-color 0.2s, box-shadow 0.2s;
        }

        .form-group input:focus,
        .form-group select:focus,
        .form-group textarea:focus {
            outline: none;
            border-color: #1e6fe0;
            box-shadow: 0 0 0 2px rgba(30, 111, 224, 0.2);
        }

        .btn-save {
            width: 50%;
            /* shorter button too */
            max-width: 250px;
            display: block;
            margin: 1.5rem auto 0 auto;
            background: #1e6fe0;
            color: white;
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
            cursor: pointer;
        }

        .btn-save:hover {
            background: #155bb5;
            transform: translateY(-2px);
        }

        textarea.form-control {
            min-height: 100px;
            resize: vertical;
        }
    </style>

    <div class="form-container">
        <div class="form-card">
            <h2>Add New Book</h2>
            <form method="POST" action="{{ route('admin.books.store') }}" enctype="multipart/form-data">
                @csrf

                <div class="form-group">
                    <label>Category</label>
                    <select name="category">
                        <option value="">Select Category</option>
                        @php
                            $categories = ['Books', 'Reference', 'Fiction', 'THESIS', 'Filipiniana', 'Reserved', 'Reading Books Kit', 'Childrens Book'];
                        @endphp
                        @foreach($categories as $cat)
                            <option value="{{ $cat }}" {{ old('category', $book->category ?? '') == $cat ? 'selected' : '' }}>
                                {{ $cat }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="form-group">
                    <label>ISBN</label>
                    <input type="text" name="isbn" value="{{ old('isbn', $book->isbn ?? '') }}">
                </div>
                <div class="form-group">
                    <label class="form-label">Cover Image</label>
                    <input type="file" name="cover_image" class="form-control">
                </div>
                <div class="form-group">
                    <label>Title</label>
                    <input type="text" name="title" value="{{ old('title', $book->title ?? '') }}" required>
                </div>

                <div class="form-group">
                    <label>Author</label>
                    <input type="text" name="author" value="{{ old('author', $book->author ?? '') }}">
                </div>

                <div class="form-group">
                    <label>Year Published</label>
                    <input type="number" name="year_published"
                        value="{{ old('year_published', $book->year_published ?? '') }}">
                </div>

                <div class="form-group">
                    <label>Edition</label>
                    <input type="text" name="edition" value="{{ old('edition', $book->edition ?? '') }}">
                </div>

                <div class="form-group">
                    <label>Name of Publication</label>
                    <input type="text" name="publication_name"
                        value="{{ old('publication_name', $book->publication_name ?? '') }}">
                </div>

                <div class="form-group">
                    <label>Place of Publisher</label>
                    <input type="text" name="publisher_place"
                        value="{{ old('publisher_place', $book->publisher_place ?? '') }}">
                </div>

                <div class="form-group">
                    <label>Subject</label>
                    <input type="text" name="subject" value="{{ old('subject', $book->subject ?? '') }}">
                </div>

                <div class="form-group">
                    <label>Call Number</label>
                    <input type="text" name="call_number" value="{{ old('call_number', $book->call_number ?? '') }}">
                </div>

                <div class="form-group">
                    <label>Content / Description</label>
                    <textarea name="content">{{ old('content', $book->content ?? '') }}</textarea>
                </div>

                <div class="form-group">
                    <label>Quantity</label>
                    <input type="number" name="quantity" value="{{ old('quantity', $book->quantity ?? 1) }}">
                </div>

                <div class="form-group">
                    <label>Barcode</label>
                    <input type="text" name="barcode" id="barcodeInput" placeholder="Scan or leave empty for auto-generate">
                </div>

                <button type="submit" class="btn-save">Save Book</button>
            </form>
        </div>
    </div>

@endsection