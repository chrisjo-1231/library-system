@extends('admin.layout.app')

@section('content')
    <style>
        body {
            background: #f8f9fc;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }

        .patrons-container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 2rem 1rem;
        }

        .patrons-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 2rem;
        }

        .patrons-header h1 {
            font-size: 1.75rem;
            font-weight: 700;
            color: #1e6fe0;
        }

        .patrons-grid {
            display: grid;
            grid-template-columns: 1fr;
            gap: 1.5rem;
        }

        @media (min-width: 768px) {
            .patrons-grid {
                grid-template-columns: repeat(2, 1fr);
            }
        }

        @media (min-width: 1200px) {
            .patrons-grid {
                grid-template-columns: repeat(3, 1fr);
            }
        }

        .patron-card {
            background: #fff;
            border-radius: 1rem;
            box-shadow: 0 8px 20px rgba(0, 0, 0, 0.08);
            padding: 1.5rem;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            transition: transform 0.2s, box-shadow 0.2s;
        }

        .patron-card:hover {
            transform: translateY(-2px);
            box-shadow: 0 12px 28px rgba(0, 0, 0, 0.12);
        }

        .patron-info h5 {
            font-size: 1.25rem;
            font-weight: 700;
            color: #1e6fe0;
            margin-bottom: 0.5rem;
        }

        .patron-info p {
            font-size: 0.95rem;
            color: #495057;
            margin-bottom: 0.25rem;
        }

        .patron-info i {
            color: #1e6fe0;
            margin-right: 0.25rem;
        }

        .badge {
            display: inline-block;
            padding: 0.25em 0.5em;
            border-radius: 0.5rem;
            font-size: 0.75rem;
            font-weight: 600;
            margin-right: 0.25rem;
            color: #fff;
        }

        .badge-grade {
            background: #1e6fe0;
        }

        .badge-section {
            background: #6c757d;
        }

        .patron-actions {
            display: flex;
            gap: 0.75rem;
            margin-top: 1rem;
        }

        .btn-edit,
        .btn-delete {
            font-weight: 600;
            border-radius: 0.5rem;
            /* slightly rounded */
            padding: 0.35rem 0.75rem;
            /* normal button padding */
            font-size: 0.9rem;
            border: none;
            transition: 0.2s;
        }

        .btn-edit {
            background: #1e6fe0;
            color: #fff;
        }

        .btn-edit:hover {
            background: #155bb5;
            transform: translateY(-1px);
        }

        .btn-delete {
            background: #dc3545;
            color: #fff;
        }

        .btn-delete:hover {
            background: #b71c2a;
            transform: translateY(-1px);
        }

        .empty-state {
            text-align: center;
            padding: 4rem 0;
            color: #adb5bd;
        }

        .empty-state i {
            font-size: 3rem;
            margin-bottom: 0.5rem;
        }
    </style>

    <div class="patrons-container">
        <div class="patrons-header">
            <h1>Library Patrons</h1>
            <a href="{{ route('admin.patrons.create') }}" class="btn btn-primary d-flex align-items-center">
                <i class="bi bi-person-plus me-2"></i> Add Patron
            </a>
        </div>

        @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif

        @if($patrons->count())
            <div class="patrons-grid">
                @foreach($patrons as $patron)
                    <div class="patron-card">
                        <div class="patron-info">
                            <h5>{{ $patron->first_name }} {{ $patron->last_name }}</h5>
                            <p><i class="bi bi-envelope"></i>{{ $patron->email }}</p>
                            <p><i class="bi bi-telephone"></i>{{ $patron->phone ?? '-' }}</p>
                            <p><i class="bi bi-geo-alt"></i>{{ $patron->address ?? '-' }}</p>
                            <div class="mt-2">
                                <span class="badge badge-grade">Grade: {{ $patron->grade ?? '-' }}</span>
                                <span class="badge badge-section">Section: {{ $patron->section ?? '-' }}</span>
                            </div>
                        </div>

                        <div class="patron-actions">
                            <form action="{{ route('admin.patrons.edit', $patron) }}" method="GET">
                                <button type="submit" class="btn-edit">
                                    <i class="bi bi-pencil me-1"></i> Edit
                                </button>
                            </form>
                            <form action="{{ route('admin.patrons.destroy', $patron) }}" method="POST"
                                onsubmit="return confirm('Delete this patron?');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn-delete">
                                    <i class="bi bi-trash me-1"></i> Delete
                                </button>
                            </form>
                        </div>
                    </div>
                @endforeach
            </div>
        @else
            <div class="empty-state">
                <i class="bi bi-people"></i>
                <p>No patrons found.</p>
            </div>
        @endif
    </div>
@endsection