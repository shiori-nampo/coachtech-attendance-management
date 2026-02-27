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
              <div class="input-group">
                <input class="detail-form__time" type="time" name="clock_in" value="{{ $attendance->clock_in->format('H:i') }}">
                <span class="time-bar">~</span>
                <input class="detail-form__time input-right" type="time" name="clock_out" value="{{ optional($attendance->clock_out)->format('H:i') }}">
              </div>
            @else
              <div class="input-group">
                <span class="detail-form__text-left">{{ $attendance->clock_in->format('H:i') }}</span>
                <span class="time-bar">~</span>
                <span class="detail-form__text-right">{{ optional($attendance->clock_out)->format('H:i') }}</span>
              </div>
            @endif

            @error('clock_in')
              <p class="detail-form__error">{{ $message }}</p>
            @enderror

            @error('clock_out')
              <p class="detail-form__error">{{ $message }}</p>
            @enderror
          </td>
        </tr>

        @php
          $firstBreak = $attendance->breakTimes[0] ?? null;

          $requestedBreaks = $attendance->application->requested_data['breaks'] ?? [];
          $requestedFirstBreak = $requestedBreaks[0] ?? null;
        @endphp

        <tr class="detail-form__row">
          <th class="detail-form__header">休憩</th>
          <td class="detail-form__data">
            @if ($isEditable)
              <div class="input-group">
                <input class="detail-form__break input-left" type="time" name="breaks[0][start]" value="{{ old('breaks.0.start',optional($firstBreak?->start_time)->format('H:i')) }}">
                <span class="time-bar">~</span>
                <input class="detail-form__break input-right" type="time" name="breaks[0][end]" value="{{ old('breaks.0.end', optional($firstBreak?->finish_time)->format('H:i')) }}">
              </div>
            @elseif ($attendance->application && $requestedFirstBreak)
              <div class="input-group">
                <span class="detail-form__text-left">{{ $requestedFirstBreak['start'] ?? '' }}</span>
                <span class="time-bar">~</span>
                <span class="detail-form__text-right">{{ $requestedFirstBreak['end'] ?? '' }}</span>
              </div>
            @elseif ($firstBreak)
              <div class="input-group">
                <span class="detail-form__tex-left">{{ $firstBreak->start_time->format('H:i') }}</span>
                <span class="time-bar">~</span>
                <span class="detail-form__text-right">{{ $firstBreak->finish_time->format('H:i') }}</span>
              </div>
            @else
            <span>-</span>
            @endif

            @error('breaks.0.start')
            <p class="detail-form__error">{{ $message }}</p>
            @enderror

            @error('breaks.0.end')
            <p class="detail-form__error">{{ $message }}</p>
            @enderror
          </td>
        </tr>

        @php
          $secondBreak = $attendance->breakTimes[1] ?? null;

          $requestedBreaks = $attendance->application->requested_data['breaks'] ?? [];
          $requestedSecondBreak = $requestedBreaks[1] ?? null;
        @endphp

        @if ($isEditable || $secondBreak)
        <tr class="detail-form__row">
          <th class="detail-form__header">休憩2</th>
          <td class="detail-form__data">
            @if ($isEditable)
            <div class="input-group">
              <input class="detail-form__break input-left" type="time" name="breaks[1][start]" value="{{ optional($secondBreak?->start_time)->format('H:i') }}"><span class="time-bar">~</span>
              <input class="detail-form__break input-right" type="time" name="breaks[1][end]" value="{{ optional($secondBreak?->finish_time)->format('H:i') }}">
            </div>
            @elseif ($attendance->application && $requestedSecondBreak)
              <div class="input-group">
                <span class="detail-form__text-left">{{ $requestedSecondBreak['start'] ?? '' }}</span>
                <span class="time-bar">~</span>
                <span class="detail-form__text-right">{{ $requestedSecondBreak['end'] ?? '' }}</span>
              </div>
            @elseif ($secondBreak)
              <div class="input-group">
                <span class="detail-form__text-left">{{ $secondBreak->start_time->format('H:i') }}</span>
                <span class="time-bar">~</span>
                <span class="detail-form__text-right">{{ $secondBreak->finish_time->format('H:i') }}</span>
              </div>
            @else
              <span>-</span>
            @endif

            @error('breaks.1.start')
              <p class="detail-form__error">{{ $message }}</p>
            @enderror

            @error('breaks.1.end')
            <p class="detail-form__error">{{ $message }}</p>
            @enderror
          </td>
        </tr>
        @endif
        <tr class="detail-form__row">
          <th class="detail-form__header">備考</th>
          <td class="detail-form__data">
            @if ($isEditable)
              <textarea class="detail-form__remarks" name="remarks">{{ old('remarks')}}</textarea>
            @else
              <p class="detail-form__remarks-text">
                {{ $attendance->application->requested_data['remarks'] ?? '' }}</p>
            @endif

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
        <p class="detail-form__message">*承認待ちのため修正はできません。</p>
      @endif
      </div>
    </form>
  </div>
</div>
@endsection