<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>@yield('title', 'Shop System')</title>
  <style>
    * { box-sizing: border-box; }
    body { font-family: Arial, sans-serif; margin: 0; padding: 20px; background: #f5f5f5; }
    .container { max-width: 960px; margin: 0 auto; background: #fff; padding: 24px; border-radius: 8px; }
    h1 { margin-top: 0; }
    .flash { padding: 12px 16px; margin-bottom: 16px; border-radius: 4px; }
    .flash-success { background: #d4edda; color: #155724; border: 1px solid #c3e6cb; }
    .flash-error { background: #f8d7da; color: #721c24; border: 1px solid #f5c6cb; }
    table { width: 100%; border-collapse: collapse; margin-top: 16px; }
    th, td { border: 1px solid #ddd; padding: 10px; text-align: left; }
    th { background: #f0f0f0; }
    .actions { display: flex; gap: 16px; align-items: flex-end; margin-bottom: 24px; flex-wrap: wrap; }
    .actions form { display: flex; gap: 8px; align-items: flex-end; }
    label { display: block; font-size: 14px; margin-bottom: 4px; }
    button, .btn { padding: 8px 16px; cursor: pointer; border: 1px solid #ccc; background: #fff; border-radius: 4px; text-decoration: none; color: #333; display: inline-block; }
    button[type="submit"] { background: #007bff; color: #fff; border-color: #007bff; }
    .btn-export { background: #28a745; color: #fff; border-color: #28a745; }
    .empty { color: #666; font-style: italic; }
  </style>
</head>
<body>
  <div class="container">
    @if (session('success'))
      <div class="flash flash-success">{{ session('success') }}</div>
    @endif

    @if (session('error'))
      <div class="flash flash-error">{{ session('error') }}</div>
    @endif

    @if ($errors->any())
      <div class="flash flash-error">
        <ul style="margin: 0; padding-left: 20px;">
          @foreach ($errors->all() as $error)
            <li>{{ $error }}</li>
          @endforeach
        </ul>
      </div>
    @endif

    @yield('content')
  </div>
</body>
</html>
