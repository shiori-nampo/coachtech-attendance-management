@extends('layouts.app')

@section('css')
<link rel="stylesheet" href="{{ asset('css/admin/requests/index.css') }}"/>
@endsection


@section('content')
<div class="request-content">
  <div class="request-content__inner">
    <h1 class="request-content__heading"><span class="request-content__bar"></span>申請一覧</h1>
    <div class="request-content__tabs">
      <a class="request-content__before {{ $status === 'pending' ? 'active' : '' }}" href="{{ route('admin.requests',['status' => 'pending']) }}">承認待ち</a>
      <a class="request-content__after {{ $status === 'approved' ? 'active' : '' }}" href="{{ route('admin.requests',['status' => 'approved']) }}">承認済み</a>
    </div>
    <div class="request-content__list">
      <table class="request-content__table">
        <tr class="request-content__row">
          <th class="request-content__header">状態</th>
          <th class="request-content__header">名前</th>
          <th class="request-content__header">対象日時</th>
          <th class="request-content__header">申請理由</th>
          <th class="request-content__header">申請日時</th>
          <th class="request-content__header">詳細</th>
        </tr>
        @foreach ($applications as $application)
        <tr class="request-content__row">
          <td class="request-content__data">{{ $application->status_label }}</td>
          <td class="request-content__data">{{ $application->user->name }}</td>
          <td class="request-content__data">{{ $application->attendance->work_date?->format('Y/m/d') }}</td>
          <td class="request-content__data">{{ $application->requested_data['remarks'] ?? '' }}</td>
          <td class="request-content__data">{{ $application->created_at->format('Y/m/d') }}</td>
          <td class="request-content__data">
            <a class="request-content__link" href="{{ route('requests.show', ['attendance_correct_request_id' => $application->id]) }}">詳細</a>
          </td>
        </tr>
        @endforeach
      </table>
    </div>
  </div>
</div>
@endsection