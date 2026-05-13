<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Fruit;
use Barryvdh\DomPDF\Facade\Pdf;
use Maatwebsite\Excel\Facades\Excel;
use App\Exports\FruitExport;

class ReportController extends Controller
{
    /**
     * Display fruit reports
     */
    public function index(Request $request)
    {
        $query = Fruit::query();

        // Filter by category
        if ($request->filled('category')) {
            $query->where('category', $request->category);
        }

        // Filter by availability
        if ($request->filled('availability')) {
            $query->where('availability', $request->availability);
        }

        $fruits = $query->get();

        return view('reports.index', compact('fruits'));
    }

    /**
     * Export PDF
     */
    public function exportPDF()
    {
        $fruits = Fruit::all();

        $pdf = Pdf::loadView(
            'reports.pdf',
            compact('fruits')
        );

        return $pdf->download('fruit-report.pdf');
    }

    /**
     * Export Excel
     */
    public function exportExcel()
    {
        return Excel::download(
            new FruitExport,
            'fruit-report.xlsx'
        );
    }
}