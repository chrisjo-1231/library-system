@extends('admin.layout.app')

@section('content')
    <style>
        body {
            background: #f1f3f6;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }

        .page-header {
            background: #2f5d8c;
            padding: 1.5rem 2rem;
            color: white;
            border-radius: 0.75rem;
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 2rem;
            box-shadow: 0 6px 20px rgba(0, 0, 0, 0.12);
        }

        .page-header h2 {
            font-size: 1.5rem;
            font-weight: 700;
            margin: 0;
        }

        .page-header nav a {
            color: white;
            margin-left: 1rem;
            font-weight: 600;
            transition: color 0.2s;
        }

        .page-header nav a:hover {
            color: #cce0ff;
        }

        .opac-container {
            max-width: 6xl;
            margin: 0 auto;
            padding: 0 1rem;
        }

        /* Search Form */
        .search-box {
            display: flex;
            justify-content: center;
            gap: 0.5rem;
            margin-bottom: 2rem;
        }

        .search-input {
            width: 100%;
            max-width: 400px;
            padding: 0.75rem 1rem;
            border-radius: 0.75rem;
            border: 1px solid #d1d5db;
            transition: 0.2s;
        }

        .search-input:focus {
            outline: none;
            border-color: #1e6fe0;
            box-shadow: 0 0 0 2px rgba(30, 111, 224, 0.2);
        }

        .search-btn {
            background: #1e6fe0;
            color: white;
            padding: 0.75rem 1.5rem;
            border-radius: 0.75rem;
            font-weight: 600;
            transition: 0.2s;
        }

        .search-btn:hover {
            background: #155bb5;
            transform: translateY(-2px);
        }

        /* Books Grid */
        .books-grid {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 1.5rem;
            justify-items: center;
        }

        @media(min-width: 640px) {
            .books-grid {
                grid-template-columns: repeat(3, 1fr);
            }
        }

        @media(min-width: 768px) {
            .books-grid {
                grid-template-columns: repeat(4, 1fr);
            }
        }

        @media(min-width: 1024px) {
            .books-grid {
                grid-template-columns: repeat(5, 1fr);
            }
        }

        .book-card {
            display: flex;
            flex-direction: column;
            align-items: center;
            text-align: center;
            transition: transform 0.2s, box-shadow 0.2s;
        }

        .book-card:hover {
            transform: translateY(-4px);
        }

        .bubble-cover {
            width: 130px;
            height: 130px;
            border-radius: 50%;
            overflow: hidden;
            box-shadow: 0 8px 20px rgba(0, 0, 0, 0.15);
            margin-bottom: 0.5rem;
        }

        .bubble-cover img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .book-title {
            font-size: 0.875rem;
            font-weight: 600;
            color: #1f2937;
            width: 130px;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }

        .book-author {
            font-size: 0.75rem;
            color: #6b7280;
            width: 130px;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
            margin-bottom: 0.5rem;
        }

        .view-btn {
            display: inline-block;
            width: 130px;
            background: #1e6fe0;
            color: white;
            font-size: 0.75rem;
            font-weight: 600;
            padding: 0.5rem;
            border-radius: 0.75rem;
            transition: 0.2s;
            text-align: center;
        }

        .view-btn:hover {
            background: #155bb5;
            transform: translateY(-2px);
        }

        .pagination-wrapper {
            margin-top: 2rem;
            display: flex;
            justify-content: center;
        }
    </style>

    <div class="opac-container">
        <!-- Page Header -->
        <div class="page-header">
            <h2>LPIHS School Library Online Public Access Catalog (OPAC)</h2>
        </div>

        <!-- Search Form -->
        <form action="{{ route('admin.opac.index') }}" method="GET" class="search-box">
            <input type="text" name="q" placeholder="Search books..." value="{{ request('q') }}" class="search-input">
            <button type="submit" class="search-btn">Search</button>
        </form>

        <!-- Books Grid -->
        <div class="books-grid">
            @forelse($books as $book)
                <div class="book-card">
                    <div class="bubble-cover">
                        @if($book->cover_image)
                            <img src="{{ asset('storage/' . $book->cover_image) }}" alt="{{ $book->title }}">
                        @else
                            <div class="flex items-center justify-center w-full h-full bg-gray-200 text-gray-400">
                                No Image
                            </div>
                        @endif
                    </div>

                    <div class="book-title" title="{{ $book->title }}">{{ $book->title }}</div>
                    <div class="book-author" title="{{ $book->author }}">{{ $book->author }}</div>

                    <a href="{{ route('admin.opac.show', $book->id) }}" class="view-btn">
                        View Details
                    </a>
                </div>
            @empty
                <p class="col-span-full text-center text-gray-500">No books found.</p>
            @endforelse
        </div>


    </div>
@endsection