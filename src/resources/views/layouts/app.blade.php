<!DOCTYPE html>
<html lang="ja">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>coachtech勤怠管理アプリ</title>
  <link rel="stylesheet" href="https://unpkg.com/ress/dist/ress.min.css" />
  <link rel ="stylesheet" href="{{ asset('css/layouts/common.css') }}"/>
  @yield('css')
</head>
<body>
  <div class="app">
    <header class="header">
      <div class="header__inner">
          <img src="{{ asset('images/logo.png') }}"/>

          @auth
          <nav class="header-nav">
            <ul>
              @if (Auth::user()->is_admin)
                <li><a href="{{ route('admin.index') }}">勤怠一覧</a></li>
                <li><a href="{{ route('staff.index') }}">スタッフ一覧</a></li>
                <li><a href="{{ route('admin.requests') }}">申請一覧</a></li>
              @else
                  @if (!empty($afterWork))
                    <li><a href="{{  route('attendance.index') }}">今月の出勤一覧</a></li>
                    <li><a href="{{ route('requests.index') }}">申請一覧</a></li>
                  @else
                    <li><a href="{{ route('attendance.create') }}">勤怠</a></li>
                    <li><a href="{{ route('attendance.index') }}">勤怠一覧</a></li>
                    <li><a href="{{ route('requests.index') }}">申請</a></li>
                  @endif
              @endif
            </ul>
          </nav>
          <form class="logout-form" action="{{ route ('logout') }}" method="post">
            @csrf
            <button class="logout__btn" type="submit">ログアウト</button>
          </form>
          @endauth
      </div>
    </header>
    @yield('content')
  </div>
</body>
</html>