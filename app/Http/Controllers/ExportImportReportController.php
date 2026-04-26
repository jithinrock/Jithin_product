<?php

namespace App\Http\Controllers;
use App\Jobs\GeneratePdfReport;
use App\Models\Product;

use Barryvdh\DomPDF\facade\Pdf;
use Illuminate\Http\Request;

class ExportImportReportController extends Controller
{
    public function exportPdf($id){
        $product = Product::with('inventories')->findOrFail($id);
        $pdf = Pdf::loadView('reports.pdf', compact('product'));
        return $pdf->download('product-' . $product->product_name . '.pdf');
    }
}
