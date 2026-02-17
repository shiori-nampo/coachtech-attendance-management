@extends('layouts.app')

@section('css')
<link rel="stylesheet" href="{{ asset('css/admin/staff/index.css') }}"/>
@endsection


@section('content')
<div class="staff-content">
  <div class="staff-content__inner">
    <h1 class="staff-content__heading"><span class="staff-content__bar"></span>スタッフ一覧</h1>
    <div class="staff-content__list">
      <table class="staff-content__table">
        <tr class="staff-content__row">
          <th class="staff-content__header">名前</th>
          <th class="staff-content__header">メールアドレス</th>
          <th class="staff-content__header">月次勤怠</th>
        </tr>
        @foreach ($users as $user)
        <tr class="staff-content__row">
          <td class="staff-content__data">{{ $user->name }}</td>
          <td class="staff-content__data">{{ $user->email }}</td>
          <td class="staff-content__data">
            <a class="staff-content__link" href="{{ route('staff.show', $user->id) }}">詳細</a>
          </td>
        </tr>
        @endforeach
      </table>
    </div>
  </div>
</div>
@endsection