@extends('layouts.app')

@section('css')
<link rel="stylesheet" href="{{ asset('css/requests/index.css') }}">
@endsection


@section('content')
<div class="request-form">
  <div class="request-form__inner">
    <h1 class="request-form__heading">
      <span class="request-form__bar"></span>
      申請一覧</h1>
    <div class="request-form__tab">
      <a class="request-form__before {{ $status === 'pending' ? 'active' : '' }}" href="{{ route('requests.index',['status' =>  'pending']) }}">承認待ち</a>
      <a class="request-form__after {{ $status === 'approved' ? 'active' : '' }}" href="{{ route('requests.index',['status' => 'approved']) }}">承認済み</a>
    </div>
    <div class="request-form__list">
      <table class="request-form__table">
        <tr class="request-form__row">
          <th class="request-form__header">状態</th>
          <th class="request-form__header">名前</th>
          <th class="request-form__header">対象日時</th>
          <th class="request-form__header">申請理由</th>
          <th class="request-form__header">申請日時</th>
          <th class="request-form__header">詳細</th>
        </tr>
        @foreach ($applications as $application)
        <tr class="request-form__row">
          <td class="request-form__data">{{ $application->status_label }}</td>
          <td class="request-form__data">{{ $application->user->name }}</td>
          <td class="request-form__data">{{ $application->attendance->work_date?->format('Y/m/d') }}</td>
          <td class="request-form__data">{{ $application->requested_data['remarks'] ?? '' }}</td>
          <td class="request-form__data">{{ $application->created_at->format('Y/m/d') }}</td>
          <td class="request-form__data">
            <a class="request-form__detail" href="{{ route('attendance.show', $application->attendance_id) }}">詳細</a>
          </td>
        </tr>
        @endforeach
      </table>
    </div>
  </div>
</div>
@endsection