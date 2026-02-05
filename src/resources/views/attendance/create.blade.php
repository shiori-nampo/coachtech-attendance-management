@extends('layouts.app')

@section('css')
<link rel="stylesheet" href="{{ asset('css/attendance/create.css') }}"/>
@endsection


@section('content')
<div class="attendance-form">
  <form class="attendance-form__form" action="{{ route('attendance.store') }}" method="post">
    @csrf
    <div class="attendance-form__inner">
      <p class="attendance-form__status">
        {{ $statusLabel }}
      </p>

      <p class="current-date">{{ $nowDate }}</p>
      <p class="current-time">{{ $nowTime }}</p>

      @if ($status === 'before_work')
      <button class="attendance-form__btn attendance-btn" type="submit" name="action" value="clock_in">出勤</button>

      @elseif ($status === 'working')
      <div class="attendance-form__btns">
        <button class="attendance-form__btn attendance-btn" type="submit"     name="action" value="clock_out">退勤</button>
        <button class="attendance-form__btn break-btn" type="submit" name="action" value="break_start">休憩入</button>
      </div>

      @elseif ($status === 'breaking')
      <button class="attendance-form__btn break-btn" type="submit" name="action" value="break_end">休憩戻</button>

      @elseif ($status === 'finished')
      <p class="attendance-form__message">お疲れ様でした。</p>
      @endif
    </div>
  </form>
</div>
@endsection