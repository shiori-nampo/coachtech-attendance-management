@extends('layouts.app')

@section('css')
<link rel="stylesheet" href="{{ asset('css/attendance/index.css') }}"/>
@endsection


@section('content')
<div class="attendance-content">
  <div class="attendance-content__inner">
  <h1 class="attendance-content__heading"><span class="attendance-content__bar"></span>勤怠一覧</h1>
  <div class="attendance-content__month">
    <a class="month-current" href="{{ route('attendance.index',['month' => $currentDate->copy()->subMonth()->format('Y-m')]) }}"><span class="month-current__left">⬅︎</span>前月</a>
    <div class="month-current">
      <span class="calendar-icon">🗓️</span>
      <span class="calendar-month">{{ $currentMonth }}</span>
    </div>
    <a class="month-current" href="{{ route('attendance.index',['month' => $currentDate->copy()->addMonth()->format('Y-m')]) }}">翌月<span class="month-current__right">➡︎</span></a>
  </div>
  <div class="attendance-content__list">
    <table class="attendance-content__table">
      <tr class="attendance-content__row">
        <th class="attendance-content__header">日付</th>
        <th class="attendance-content__header">出勤</th>
        <th class="attendance-content__header">退勤</th>
        <th class="attendance-content__header">休憩</th>
        <th class="attendance-content__header">合計</th>
        <th class="attendance-content__header">詳細</th>
      </tr>
      @foreach ($dates as $date)
      @php
        $attendance = $attendances[$date->toDateString()] ?? null;

        $breakMinutes = $attendance?->breakMinutes();
        $workMinutes = $attendance?->workingMinutes();

        $formatTime = function ($minutes) {
          if ($minutes === null) return '-';
          $h = floor($minutes/ 60);
          $m = $minutes % 60;
          return sprintf('%d:%02d', $h, $m);
        };
      @endphp

      <tr class="attendance-content__row">
        <td class="attendance-content__data">{{ $date->format('m/d') }}({{ ['日','月','火','水','木','金','土'][$date->dayOfWeek] }})</td>
        <td class="attendance-content__data">{{ $attendance?->clock_in?->format('H:i') ?? '-' }}</td>
        <td class="attendance-content__data">{{ $attendance?->clock_out?->format('H:i') ?? '-' }}</td>
        <td class="attendance-content__data">{{ gmdate('H:i', $attendance->break_minutes * 60) }}</td>
        <td class="attendance-content__data">{{ $attendance->working_time_formatted }}</td>
        <td class="attendance-content__data">
          @if ($attendance)
            <a class="detail-btn" href="{{ route('attendance.show', $attendance->id) }}">詳細</a>
          @else
            -
          @endif
        </td>
      </tr>
      @endforeach
    </table>
  </div>
  </div>
</div>
@endsection