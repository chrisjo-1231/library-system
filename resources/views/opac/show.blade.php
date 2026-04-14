@extends('admin.layout.app')

@section('content')
    <style>
        body {
            background: #f1f3f6;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }

        .book-detail-container {
            min-height: 90vh;
            padding: 2rem 1rem;
            display: flex;
            justify-content: center;
        }

        .book-card {
            width: 100%;
            max-width: 600px;
            background: #fff;
            border-radius: 1rem;
            box-shadow: 0 12px 28px rgba(0, 0, 0, 0.12);
            overflow: hidden;
            transition: transform 0.3s ease, box-shadow 0.3s ease;
        }

        .book-card:hover {
            transform: translateY(-3px);
            box-shadow: 0 16px 36px rgba(0, 0, 0, 0.18);
        }

        .book-header {
            background: linear-gradient(90deg, #4f9cf9, #1e6fe0);
            color: #fff;
            padding: 2rem 1.5rem;
            text-align: center;
        }

        .book-header h1 {
            font-weight: 700;
            font-size: 1.75rem;
            margin: 0;
        }

        .book-body {
            padding: 2rem 1.5rem;
        }

        .book-body p {
            margin-bottom: 0.5rem;
        }

        .book-cover {
            width: 100%;
            max-width: 180px;
            height: 240px;
            border-radius: 0.75rem;
            overflow: hidden;
            box-shadow: 0 8px 20px rgba(0, 0, 0, 0.15);
            margin-bottom: 1rem;
            flex-shrink: 0;
        }

        .book-cover img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .availability-badge {
            display: inline-block;
            margin-top: 0.5rem;
            padding: 0.25rem 0.75rem;
            border-radius: 9999px;
            font-weight: 600;
            font-size: 0.8rem;
        }

        .available {
            background: #d1fae5;
            color: #065f46;
        }

        .not-available {
            background: #fee2e2;
            color: #991b1b;
        }

        .back-link {
            display: inline-block;
            margin-top: 1.5rem;
            text-decoration: none;
            color: #1e6fe0;
            font-weight: 600;
            transition: color 0.2s;
        }

        .back-link:hover {
            color: #155bb5;
        }

        @media(min-width: 768px) {
            .book-detail-flex {
                display: flex;
                gap: 2rem;
            }
        }
    </style>

    <div class="book-detail-container">
        <div class="book-card">
            <!-- Header -->
            <div class="book-header">
                <h1>{{ $book->title }}</h1>
            </div>

            <!-- Body -->
            <div class="book-body">
                <div class="book-detail-flex">
                    <!-- Cover -->
                    <div class="book-cover">
                        @if($book->cover_image)
                            <img src="{{ asset('storage/' . $book->cover_image) }}" alt="{{ $book->title }}">
                        @else
                            <div class="w-full h-full flex items-center justify-center text-gray-400 bg-gray-100">
                                No Image
                            </div>
                        @endif
                    </div>

                    <!-- Info -->
                    <div class="flex-1">
                        <p><span class="font-semibold">Author:</span> {{ $book->author }}</p>
                        <p><span class="font-semibold">ISBN:</span> {{ $book->isbn }}</p>
                        <p><span class="font-semibold">Available Quantity:</span> {{ $book->available_quantity }}</p>

                        <!-- Availability Badge -->
                        @if($book->available_quantity > 0)
                            <span class="availability-badge available">Available</span>
                        @else
                            <span class="availability-badge not-available">Not Available</span>
                        @endif

                        <!-- Description -->
                        @if($book->description)
                            <div class="mt-4 text-gray-700">
                                <h3 class="font-semibold mb-1">Description:</h3>
                                <p>{{ $book->description }}</p>
                            </div>
                        @endif

                        <!-- Back Button -->
                        <a href="{{ route('admin.opac.index') }}" class="back-link">
                            &larr; Back to OPAC
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection