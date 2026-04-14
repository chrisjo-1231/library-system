<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Patron;
use App\Models\Circulation;
use App\Models\Book;
use Barryvdh\DomPDF\Facade\Pdf; // tama na import

class ReportController extends Controller
{
    // Reports dashboard
    public function index()
    {
        return view('admin.reports.index');
    }

    // Patrons PDF
    public function generatePatronsPDF()
    {
        $patrons = Patron::all();
        $pdf = Pdf::loadView('admin.reports.patrons', compact('patrons')); // <-- Pdf
        return $pdf->download('patrons_report.pdf');
    }

    // Circulation PDF
    public function generateCirculationPDF()
    {
        $circulations = Circulation::with(['book', 'patron'])->get();
        $pdf = Pdf::loadView('admin.reports.circulation', compact('circulations')); // <-- Pdf
        return $pdf->download('circulation_report.pdf');
    }

    // Catalog PDF
    public function generateCatalogPDF()
    {
        $books = Book::all();
        $pdf = Pdf::loadView('admin.reports.catalog', compact('books')); // <-- Pdf
        return $pdf->download('catalog_report.pdf');
    }
}