<!DOCTYPE html>
<html lang="ja">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>coachtech勤怠管理アプリ</title>
  <link rel="stylesheet" href="https://unpkg.com/ress/dist/ress.min.css" />
  <link rel ="stylesheet" href="{{ asset('css/layouts/auth.css') }}"/>
  @yield('css')
</head>
<body>
  <div class="app">
    <header class="header">
      <div class="header-inner">
        <img src="{{ asset('images/logo.png') }}">
      </div>
    </header>
  </div>

  @yield('content')
</body>
</html>