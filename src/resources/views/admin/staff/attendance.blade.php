@extends('layouts.app')

@section('css')
<link rel="stylesheet" href="{{ asset('css/admin/staff/attendance.css') }}"/>
@endsection

@section('content')
<div class="attendance-content">
  <div class="attendance-content__inner">
    <h1 class="attendance-content__heading"><span class="attendance-content__bar"></span>{{ $user->name }}さんの勤怠</h1>
    <div class="attendance-content__month">
    <a class="month-current" href="{{ route('staff.show',[
    'id' => $user->id,
    'month' => $currentDate->copy()->subMonth()->format('Y-m')]) }}"><span class="month-current__left">⬅︎</span>前月</a>
    <div class="month-current">
      <span class="calendar-icon">🗓️</span>
      <span class="calendar-month">{{ $currentMonth }}</span>
    </div>
    <a class="month-current" href="{{ route('staff.show',[
      'id' => $user->id,
      'month' => $currentDate->copy()->addMonth()->format('Y-m')]) }}">翌月<span class="month-current__right">➡︎</span></a>
  </div>
  <div class="attendance-content__list">
    @include('partials.attendance_table')
  </div>
  <div class="csv-export">
    <a class="csv-export__btn" href="{{ route('attendance.csv', [
      'user_id' => $user->id,
      'month' => $currentDate->format('Y-m')]) }}">CSV出力</a>
  </div>
  </div>
</div>
@endsection