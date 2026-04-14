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

        .koha-back {
            display: inline-block;
            margin-bottom: 10px;
            text-decoration: none;
            color: #2f5d8c;
        }
    </style>


    <div class="koha-header">
        <h2>Add New Book</h2>
    </div>

    <a href="{{ route('admin.books.index') }}" class="koha-back">
        ← Back to Book List
    </a>


    <form method="POST" action="{{ route('admin.books.store') }}">

        @csrf

        @include('admin.books._form')

    </form>


@endsection