@extends('layouts.app')

@section('title', 'Products')

@section('content')
  <h1>Shop System</h1>

  <div class="actions">
    <form action="{{ route('products.import') }}" method="POST" enctype="multipart/form-data">
      @csrf
      <div>
        <label for="file">Import CSV / Excel</label>
        <input type="file" name="file" id="file" accept=".csv,.xlsx,.xls">
      </div>
      <button type="submit">Import Products</button>
    </form>

    <a href="{{ route('products.export') }}" class="btn btn-export">Export Products</a>
  </div>

  <h2>Product List</h2>

  @if ($products->isEmpty())
    <p class="empty">No products yet. Import a file to get started.</p>
  @else
    <table>
      <thead>
        <tr>
          <th>#</th>
          <th>Name</th>
          <th>SKU</th>
          <th>Price</th>
          <th>Quantity</th>
          <th>Description</th>
        </tr>
      </thead>
      <tbody>
        @foreach ($products as $product)
          <tr>
            <td>{{ $product->id }}</td>
            <td>{{ $product->name }}</td>
            <td>{{ $product->sku }}</td>
            <td>{{ number_format($product->price, 2) }}</td>
            <td>{{ $product->quantity }}</td>
            <td>{{ $product->description }}</td>
          </tr>
        @endforeach
      </tbody>
    </table>
  @endif
@endsection
