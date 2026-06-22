<?php

namespace App\Exports;

use App\Models\Product;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;

class ProductExport implements FromCollection, WithHeadings, WithMapping
{
  public function collection()
  {
    return Product::all();
  }

  public function headings(): array
  {
    return ['ID', 'Name', 'SKU', 'Price', 'Quantity', 'Description'];
  }

  public function map($product): array
  {
    return [
      $product->id,
      $product->name,
      $product->sku,
      $product->price,
      $product->quantity,
      $product->description,
    ];
  }
}
