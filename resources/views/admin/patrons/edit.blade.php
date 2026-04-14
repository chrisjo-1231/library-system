@extends('admin.layout.app')

@section('content')
    <style>
        body {
            background: #f1f3f6;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }

        .edit-container {
            min-height: 90vh;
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

        /* ===== Blue Header ===== */
        .edit-card .card-header {
            background: linear-gradient(90deg, #4f9cf9, #1e6fe0);
            color: white;
            padding: 2rem 1.5rem;
            text-align: center;
        }

        .edit-card .card-header i {
            font-size: 50px;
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
            max-width: 350px;
            /* limits the field length */
            margin: 0 auto 1rem auto;
            /* center fields and add bottom spacing */
            padding: 0.75rem 1rem;
            border: 1px solid #d1d5db;
            border-radius: 0.75rem;
            font-size: 0.95rem;
            transition: border-color 0.2s, box-shadow 0.2s;
            display: block;
            /* ensure margin auto centers it */
        }

        .form-control:focus {
            outline: none;
            border-color: #1e6fe0;
            box-shadow: 0 0 0 2px rgba(31, 111, 224, 0.2);
        }

        /* ===== Blue Button ===== */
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

    <div class="edit-container">
        <div class="card edit-card">
            <div class="card-header">
                <i class="bi bi-person-circle"></i>
                <h4>Edit Patron</h4>
                <small>Update patron information</small>
            </div>

            <div class="card-body">
                <form action="{{ route('admin.patrons.update', $patron) }}" method="POST">
                    @csrf
                    @method('PUT')

                    <input type="text" name="first_name" value="{{ old('first_name', $patron->first_name) }}"
                        class="form-control" placeholder="First Name" required>

                    <input type="text" name="last_name" value="{{ old('last_name', $patron->last_name) }}"
                        class="form-control" placeholder="Last Name" required>

                    <input type="email" name="email" value="{{ old('email', $patron->email) }}" class="form-control"
                        placeholder="Email" required>

                    <input type="text" name="phone" value="{{ old('phone', $patron->phone) }}" class="form-control"
                        placeholder="Phone">

                    <input type="text" name="address" value="{{ old('address', $patron->address) }}" class="form-control"
                        placeholder="Address">

                    <input type="text" name="grade" value="{{ old('grade', $patron->grade) }}" class="form-control"
                        placeholder="Grade">

                    <input type="text" name="section" value="{{ old('section', $patron->section) }}" class="form-control"
                        placeholder="Section">

                    <button type="submit" class="btn-update">
                        <i class="bi bi-check-circle"></i> Update Patron
                    </button>

                    <div class="text-center">
                        <a href="{{ route('admin.patrons.index') }}" class="back-link">
                            ← Back to Patrons
                        </a>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection