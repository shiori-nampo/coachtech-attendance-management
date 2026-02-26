@extends('layouts.app')

@section('css')
<link rel="stylesheet" href="{{ asset('css/admin/requests/approval.css') }}"/>
@endsection


@section('content')
<div class="approval-content">
  <div class="approval-content__inner">
    <h1 class="approval-content__heading"><span class="approval-content__bar"></span>勤怠詳細</h1>

    @php
      $requested = $application->requested_data;
      $breaks = $requested['breaks'] ?? [];
    @endphp

      <table class="approval-content__table">
        <tr class="approval-content__row">
          <th class="approval-content__header">名前</th>
          <td class="approval-content__data">{{ $application->user->name }}</td>
        </tr>
        <tr class="approval-content__row">
          <th class="approval-content__header">日付</th>
          <td class="approval-content__data">
            <span class="approval-content__year">{{ $application->attendance->work_date->format('Y年') }}</span>
            <span class="approval-content__month">{{ $application->attendance->work_date->format('n月j日') }}</span>
          </td>
        </tr>
          <tr class="approval-content__row">
          <th class="approval-content__header">出勤・退勤</th>
          <td class="approval-content__data">

          @php
                use Carbon\Carbon;
          @endphp

            <div class="approval-content__time">
              <span class="approval-content__input input-left">{{ $requested['clock_in'] ?? '' }}</span>
              <span class="time-bar">~</span>
              <span class="approval-content__input input-right">{{ $requested['clock_out'] ?? '' }}</span>
            </div>
          </td>
        </tr>
        <tr class="approval-content__row">
          <th class="approval-content__header">休憩</th>
          <td class="approval-content__data">
            <div class="approval-content__time">
            @php
              $break1 = $breaks[0] ?? null;
            @endphp

            @if ($break1)
              <span class="approval-content__input input-left">
                {{ $break1['start'] }}</span>
              <span class="time-bar">~</span>
              <span class="approval-content__input input-right">
                {{ $break1['end'] }}</span>
            @endif
            </div>
          </td>
        </tr>
        <tr class="approval-content__row">
          <th class="approval-content__header">休憩2</th>
          <td class="approval-content__data">
            <div class="approval-content__time">
            @php
              $break2 = $breaks[1] ?? null;
            @endphp

            @if ($break2)
              <span class="approval-content__input input-left">
                {{ $break2['start'] }}</span>
              <span class="time-bar">~</span>
              <span class="approval-content__input input-right">
                {{ $break2['end'] }}</span>
            @endif
            </div>
          </td>
        </tr>
        <tr class="approval-content__row">
          <th class="approval-content__header">備考</th>
          <td class="approval-content__data">
            <span class="approval-remarks">{{ $requested['remarks'] ?? '' }}</span>
          </td>
        </tr>
      </table>
      <div class="approval-content__btn">
        @if ($application->status === 'pending')
          <form class="approval-content__form" action="{{ route('requests.approve', $application->id) }}" method="post">
          @method('PATCH')
          @csrf
            <button class="approval-content__button" type="submit">承認</button>
          </form>
      @else
    <button class="approval-content__disabled" disabled>承認済み</button>
      @endif
      </div>
  </div>
</div>
@endsection