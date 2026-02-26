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

        $breakMinutes = $attendance?->break_minutes;
        $workMinutes = $attendance?->working_minutes;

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
        <td class="attendance-content__data">{{ $attendance ? $formatTime($attendance->break_minutes) : '-' }}</td>
        <td class="attendance-content__data">{{ $attendance->working_time_formatted ?? '-' }}</td>
        <td class="attendance-content__data">
          @if ($attendance)
            @if (auth()->user()->is_admin)
            <a class="detail-btn" href="{{ route('admin.show',  $attendance->id) }}">詳細</a>
            @else
            <a class="detail-btn" href="{{ route('attendance.show',  $attendance->id) }}">詳細</a>
            @endif
          @endif
        </td>
      </tr>
      @endforeach
    </table>