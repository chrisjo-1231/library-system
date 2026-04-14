@extends('admin.layout.app')

@section('content')

    <style>
        .dashboard-container {
            max-width: 1000px;
        }

        .dashboard-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 15px;
        }

        .dashboard-card {

            display: flex;
            align-items: center;
            gap: 15px;

            padding: 18px;

            background: white;
            border-radius: 6px;

            border: 1px solid #dcdcdc;

            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.05);

            text-decoration: none;
            color: #333;

            font-size: 18px;
            font-weight: 600;

        }

        .dashboard-card:hover {

            background: #f5f9ff;
            border-color: #2f5d8c;

        }

        .icon {

            font-size: 24px;
            width: 40px;

        }

        .header {
            background: #2f5d8c;
            color: white;
            padding: 15px;

            margin: -20px -30px 20px -30px;
            /* extend hanggang kaliwa at kanan */
            border-radius: 0;
            /* alisin rounded corners */
        }
    </style>


    <div class="dashboard-container">

        <div class="header">
            <h2>Library Management System</h2>
        </div>


        <div class="dashboard-grid">


            <a href="{{ route('admin.circulation.index') }}" class="dashboard-card">
                <div class="icon">🔄</div>
                Circulation
            </a>


            <a href="{{ route('admin.books.create') }}" class="dashboard-card">
                <div class="icon">📚</div>
                Cataloging
            </a>


            <a href="{{ route('admin.patrons.index') }}" class="dashboard-card">
                <div class="icon">👥</div>
                Patrons
            </a>


            <a href="{{ route('admin.reports.index') }}" class="dashboard-card">
                <div class="icon">📊</div>
                Reports
            </a>




        </div>

    </div>

@endsection