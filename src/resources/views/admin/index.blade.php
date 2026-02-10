@extends('layouts.app')

@section('css')
<link rel="stylesheet" href="{{ asset('css/admin/index.css') }}"/>
@endsection


@section('content')
<div class="admin-content">
  <div class="admin-content__inner">
    <h1 class="admin-content__heading"><span class="admin-content__bar"></span>{{ $currentDate->format('Y年n月j日') }}の勤怠</h1>
    <div class="admin-content__month">
      <a class="month-current" href="{{ route('admin.index',['date' => $prevDate->format('Y-m-d')]) }}"><span class="month-current__left">⬅︎</span>前日</a>
    <div class="month-current">
      <span class="calendar-icon">🗓️</span>
      <span class="calendar-month">{{ $currentDate->format('Y/m/d') }}</span>
    </div>
    <a class="month-current" href="{{ route('admin.index',['date' => $nextDate->format('Y-m-d')]) }}">翌日<span class="month-current__right">➡︎</span></a>
    </div>
    <div class="admin-content__list">
      <table class="admin-content__table">
        <tr class="admin-content__row">
          <th class="admin-content__header">名前</th>
          <th class="admin-content__header">出勤</th>
          <th class="admin-content__header">退勤</th>
          <th class="admin-content__header">休憩</th>
          <th class="admin-content__header">合計</th>
          <th class="admin-content__header">詳細</th>
        </tr>
        @foreach ($attendances as $attendance)
        <tr class="admin-content__row">
          <td class="admin-content__data">{{ $attendance->user->name }}</td>
          <td class="admin-content__data">{{ optional($attendance->clock_in)->format('H:i') }}</td>
          <td class="admin-content__data">{{ optional($attendance->clock_out)->format('H:i') }}</td>
          <td class="admin-content__data">{{ gmdate('H:i', $attendance->break_minutes * 60) }}</td>
          <td class="admin-content__data">{{ $attendance->working_time_formatted }}</td>
          <td class="admin-content__data">
            <a class="admin-content__link" href="{{ route('admin.show', $attendance->id) }}">詳細</a>
          </td>
        </tr>
        @endforeach
      </table>
    </div>
  </div>
</div>
@endsection