<?php

namespace App\Http\Controllers;

use App\Exports\ProductExport;
use App\Imports\ProductImport;
use App\Models\Product;
use Illuminate\Http\Request;
use Maatwebsite\Excel\Facades\Excel;
use Symfony\Component\HttpFoundation\BinaryFileResponse;

class ProductController extends Controller
{
  public function index()
  {
    $products = Product::all();

    return view('products.index', compact('products'));
  }

  public function import(Request $request)
  {
    $request->validate([
      'file' => 'required|mimes:xlsx,xls,csv',
    ], [
      'file.required' => 'Warning: Please select a file to upload.',
      'file.mimes' => 'Invalid file type. Only CSV and Excel files are allowed.',
    ]);

    Excel::import(
      new ProductImport,
      $request->file('file')
    );

    return back()->with('success', 'Products imported successfully.');
  }

  public function export(): BinaryFileResponse
  {
    return Excel::download(
      new ProductExport,
      'products.csv'
    );
  }
}
