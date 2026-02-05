@extends('layouts.app')

@section('css')
<link rel="stylesheet" href="{{ asset('css/attendance/detail.css') }}"/>
@endsection


@section('content')
<div class="detail-form">
  <div class="detail-form__inner">
    <h1 class="detail-form__heading"><span class="detail-form__bar"></span>勤怠詳細</h1>
    <form class="detail-form__form" action="{{ route('attendance.update', $attendance->id) }}" method="post">
      @csrf
      @method('PATCH')
      <table class="detail-form__table">
        <tr class="detail-form__row">
          <th class="detail-form__header">名前</th>
          <td class="detail-form__data detail-form__name">{{ $attendance->user->name }}</td>
        </tr>
        <tr class="detail-form__row">
          <th class="detail-form__header">日付</th>
          <td class="detail-form__data">
            <span class="detail-form__year">{{ \Carbon\Carbon::parse($attendance->work_date)->format('Y年') }}</span>
            <span class="detail-form__month">
            {{ \Carbon\Carbon::parse($attendance->work_date)->format('n月j日') }}
          </span>
        </tr>
        <tr class="detail-form__row">
          <th class="detail-form__header">出勤・退勤</th>
          <td class="detail-form__data">
            @if ($isEditable)
            <input class="detail-form__time input-left" type="time" name="clock_in" value="{{ $attendance->clock_in->format('H:i') }}">
            <span class="time-bar">~</span>
            <input class="detail-form__time input-right" type="time" name="clock_out" value="{{ optional($attendance->clock_out)->format('H:i') }}">
            @else
              {{ $attendance->clock_in->format('H:i') }}
              ~
              {{ optional($attendance->clock_out)->format('H:i') }}
            @endif

            @error('clock_time')
              <p class="detail-form__error">{{ $message }}</p>
            @enderror
          </td>
        </tr>

        @php
          $firstBreak = $attendance->breakTimes[0] ?? null;
        @endphp

        <tr class="detail-form__row">
          <th class="detail-form__header">休憩</th>
          <td class="detail-form__data">
            @if ($isEditable)
              <input class="detail-form__break input-left" type="time" name="breaks[0][start]" value="{{ optional($firstBreak?->start_time)->format('H:i') }}">
              <span class="time-bar">~</span>
              <input class="detail-form__break input-right" type="time" name="breaks[0][end]" value="{{ optional($firstBreak?->finish_time)->format('H:i') }}">
            @else
              {{ optional($firstBreak?->start_time)->format('H:i') }}
              ~
              {{ optional($firstBreak?->finish_time)->format('H:i') }}
            @endif

            @error('break_time')
            <p class="detail-form__error">{{ $message }}</p>
            @enderror
          </td>
        </tr>

        @php
          $secondBreak = $attendance->breakTimes[1] ?? null;
        @endphp

        @if ($isEditable || $secondBreak)
        <tr class="detail-form__row">
          <th class="detail-form__header">休憩2</th>
          <td class="detail-form__data">
            @if ($isEditable)
            <input class="detail-form__break input-left" type="time" name="breaks[1][start]" value="{{ optional($secondBreak?->start_time)->format('H:i') }}"><span class="time-bar">~</span>
            <input class="detail-form__break input-right" type="time" name="breaks[1][end]" value="{{ optional($secondBreak?->finish_time)->format('H:i') }}">
            @else
              {{ optional($secondBreak?->start_time)->format('H:i') }}
              <span class="time-bar">~</span>
              {{ optional($secondBreak?->finish_time)->format('H:i') }}
            @endif

            @error('break_time')
              <p class="detail-form__error">{{ $message }}</p>
            @enderror
          </td>
        </tr>
        @endif
        <tr class="detail-form__row">
          <th class="detail-form__header">備考</th>
          <td class="detail-form__data">
            <textarea class="detail-form__remarks" type="text" name="remarks">
              {{ old('remarks',optional($attendance->application)->requested_data['remarks'] ?? '' ) }}</textarea>

          @error('remarks')
          <p class="detail-form__error">{{ $message }}</p>
          @enderror
          </td>
        </tr>
      </table>
      <div class="detail-form__button">
      @if ($isEditable)
      <button class="detail-form__btn" type="submit">修正</button>
      @else
        <p class="detail-form__error">*承認待ちのため修正はできません。</p>
      @endif
      </div>
    </form>
  </div>
</div>
@endsection