<?php

namespace App\Imports;

use App\Models\Product;
use Maatwebsite\Excel\Concerns\ToModel;
use Maatwebsite\Excel\Concerns\WithHeadingRow;
use Maatwebsite\Excel\Concerns\WithUpserts;

class ProductImport implements ToModel, WithHeadingRow, WithUpserts
{
  public function model(array $row)
  {
    return new Product([
      'name' => $row['name'],
      'sku' => $row['sku'],
      'price' => $row['price'],
      'quantity' => $row['quantity'],
      'description' => $row['description'] ?? null,
    ]);
  }

  public function uniqueBy(): string
  {
    return 'sku';
  }
}
