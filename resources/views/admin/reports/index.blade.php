@extends('admin.layout.app')

@section('content')
    <div class="container py-5">
        <h1 class="h3 mb-5 text-center">Reports</h1>

        <div class="row g-4 justify-content-center">

            <!-- Patrons Report -->
            <div class="col-md-4">
                <div class="card report-card shadow-sm rounded-3 border-0 h-100">
                    <div class="card-header text-white text-center"
                        style="background: linear-gradient(90deg, #4f9cf9, #1e6fe0); border-bottom: none;">
                        <div style="font-size: 3rem;">📋</div>
                        <h5 class="mt-2">Patrons Report</h5>
                    </div>
                    <div class="card-body text-center d-flex flex-column justify-content-between">
                        <p class="text-muted mb-3">Download all patrons in PDF format.</p>
                        <a href="{{ route('admin.reports.patrons') }}" class="btn btn-primary btn-report mx-auto">
                            Download PDF
                        </a>
                    </div>
                </div>
            </div>

            <!-- Circulation Report -->
            <div class="col-md-4">
                <div class="card report-card shadow-sm rounded-3 border-0 h-100">
                    <div class="card-header text-white text-center"
                        style="background: linear-gradient(90deg, #1cc88a, #17a673); border-bottom: none;">
                        <div style="font-size: 3rem;">📚</div>
                        <h5 class="mt-2">Circulation Report</h5>
                    </div>
                    <div class="card-body text-center d-flex flex-column justify-content-between">
                        <p class="text-muted mb-3">Download circulation history in PDF.</p>
                        <a href="{{ route('admin.reports.circulation') }}" class="btn btn-success btn-report mx-auto">
                            Download PDF
                        </a>
                    </div>
                </div>
            </div>

            <!-- Catalog Report -->
            <div class="col-md-4">
                <div class="card report-card shadow-sm rounded-3 border-0 h-100">
                    <div class="card-header text-white text-center"
                        style="background: linear-gradient(90deg, #f6c23e, #dda20a); border-bottom: none;">
                        <div style="font-size: 3rem;">📖</div>
                        <h5 class="mt-2">Catalog Report</h5>
                    </div>
                    <div class="card-body text-center d-flex flex-column justify-content-between">
                        <p class="text-muted mb-3">Download catalog of books in PDF.</p>
                        <a href="{{ route('admin.reports.catalog') }}" class="btn btn-warning btn-report mx-auto">
                            Download PDF
                        </a>
                    </div>
                </div>
            </div>

        </div>
    </div>

    <style>
        body {
            background: #f1f3f6;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }

        .report-card {
            transition: transform 0.25s ease, box-shadow 0.25s ease;
        }

        .report-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 16px 36px rgba(0, 0, 0, 0.18);
        }

        .btn-report {
            font-weight: 600;
            border-radius: 0.75rem;
            padding: 0.65rem 1.2rem;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 0.5rem;
            transition: background 0.2s, transform 0.2s;
        }

        .btn-report:hover {
            transform: translateY(-2px);
            opacity: 0.95;
        }

        .card-header h5 {
            margin: 0;
            font-weight: 600;
        }
    </style>
@endsection