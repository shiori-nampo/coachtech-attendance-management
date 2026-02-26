@extends('layouts.app')


@section('css')
<link rel="stylesheet" href="{{ asset('css/admin/detail.css') }}"/>
@endsection


@section('content')
<div class="detail-form">
  <div class="detail-form__inner">
    <h1 class="detail-form__heading">
      <span class="detail-form__bar"></span>
      勤怠詳細</h1>
    <form class="detail-form__form" action="{{ route('admin.update', $attendance->id) }}" method="post">
      @method('PATCH')
      @csrf
      <table class="detail-form__table">
        <tr class="detail-form__row">
          <th class="detail-form__header">名前</th>
          <td class="detail-form__data">{{ $attendance->user->name }}</td>
        </tr>
        <tr class="detail-form__row">
          <th class="detail-form__header">日付</th>
          <td class="detail-form__data">
            <span class="detail-form__year">{{ $attendance->work_date->format('Y年') }}</span>
            <span class="detail-form__month">{{ $attendance->work_date->format('n月j日') }}</span>
          </td>
        </tr>
        <tr class="detail-form__row">
          <th class="detail-form__header">出勤・退勤</th>
          <td class="detail-form__data">
            <div class="input-group">
              <input class="detail-form__input input-left" type="time" name="clock_in" value="{{ $attendance->clock_in ? \Carbon\Carbon::parse($attendance->clock_in)->format('H:i') : '' }}"@disabled($isLocked)>
              <span class="time-bar">~</span>
              <input class="detail-form__input input-right" type="time" name="clock_out" value="{{ $attendance->clock_out ? \Carbon\Carbon::parse($attendance->clock_out)->format('H:i') : '' }}"{{ $isLocked ? 'disabled' : '' }}>
            </div>

            @error('clock_in')
              <p class="detail-form__error">{{ $message }}</p>
            @enderror

            @error('clock_out')
              <p class="detail-form__error">{{ $message }}</p>
            @enderror
          </td>
        </tr>
        <tr class="detail-form__row">
          <th class="detail-form__header">休憩</th>

          @php
            $break1 = $attendance->breakTimes[0] ?? null;
            $break2 = $attendance->breakTimes[1] ?? null;
          @endphp

          <td class="detail-form__data">
            <div class="input-group">
              <input class="detail-form__input input-left" type="time" name="breaks[0][start]" value="{{ optional($break1?->start_time)->format('H:i') }}">{{ $isLocked ? 'disabled' : '' }}
              <span class="time-bar">~</span>
              <input class="detail-form__input input-right" type="time" name="breaks[0][end]" value="{{ optional($break1?->finish_time)->format('H:i') }}">{{ $isLocked ? 'disabled' : '' }}
            </div>

            @error('breaks.0.start')
            <p class="detail-form__error">{{ $message }}</p>
            @enderror

            @error('breaks.0.end')
            <p class="detail-form__error">{{ $message }}</p>
            @enderror

          </td>
        </tr>
        <tr class="detail-form__row">
          <th class="detail-form__header">休憩2</th>
          <td class="detail-form__data">
            <div class="input-group">
              <input class="detail-form__input input-left" type="time" name="breaks[1][start]" value="{{ optional($break2?->start_time)->format('H:i') }}">{{ $isLocked ? 'disabled' : '' }}
              <span class="time-bar">~</span>
              <input class="detail-form__input input-right" type="time" name="breaks[1][end]" value="{{ optional($break2?->finish_time)->format('H:i') }}">{{ $isLocked ? 'disabled' : '' }}
            </div>

            @error('breaks.1.start')
            <p class="detail-form__error">{{ $message }}</p>
            @enderror

            @error('breaks.1.end')
            <p class="detail-form__error">{{ $message }}</p>
            @enderror
          </td>
        </tr>
        <tr class="detail-form__row">
          <th class="detail-form__header">備考</th>
          <td class="detail-form__data">
            <textarea class="detail-form__remarks" name="remarks" {{ $isLocked ? 'disabled' : '' }}>{{ old('remarks', $attendance->remarks ?? '') }}</textarea>

            @error('remarks')
              <p class="detail-form__error">{{ $message }}</p>
            @enderror

          </td>
        </tr>
      </table>
      <div class="detail-form__button">
          <button class="detail-form__btn" type="submit">修正</button>
      </div>
    </form>
  </div>
</div>
@endsection