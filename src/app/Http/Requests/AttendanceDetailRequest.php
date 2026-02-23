<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Carbon\Carbon;

class AttendanceDetailRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     *
     * @return bool
     */
    public function authorize()
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array
     */
    public function rules()
    {
        return [
            'clock_in' => ['required','date_format:H:i','before:clock_out'],
            'clock_out' => ['required','date_format:H:i','after:clock_in'],
            'breaks.*.start' => ['nullable','date_format:H:i','after_or_equal:clock_in','before:clock_out'],
            'breaks.*.end' => ['nullable','date_format:H:i','after:breaks.*.start','before_or_equal:clock_out'],
            'remarks' => ['required'],
        ];
    }


    public function withValidator($validator)
    {
        $validator->after(function ($validator) {

            if ($validator->fails()) {
                return;
            }

            if ($this->clock_in && $this->clock_out) {

            $clockIn = Carbon::createFromFormat('H:i', $this->clock_in);
            $clockOut = Carbon::createFromFormat('H:i', $this->clock_out);

            if ($clockIn >= $clockOut) {
                $validator->errors()->add(
                    'clock_in',
                    '出勤時間もしくは退勤時間が不適切な値です'
                );
            }
        }

        $clockIn = Carbon::createFromFormat('H:i', $this->clock_in);
        $clockOut = Carbon::createFromFormat('H:i', $this->clock_out);

            foreach ($this->breaks ?? []  as $index => $break) {

                $start = !empty($break['start'])
                        ? Carbon::createFromFormat('H:i', $break['start']) : null;

                $end = !empty($break['end'])
                        ? Carbon::createFromFormat('H:i', $break['end']) : null;


                if ($start && ($start < $clockIn || $start > $clockOut)) {
                    $validator->errors()->add(
                        "breaks.{$index}.start",
                        '休憩時間が不適切な値です'
                    );
                    break;
                }

                if ($end && $end > $clockOut) {
                    $validator->errors()->add(
                        "breaks.{$index}.end",
                        '休憩時間もしくは退勤時間が不適切な値です'
                    );
                    break;
                }

                if ($start && $end && $start >= $end) {
                        $validator->errors()->add(
                        "breaks.{$index}.end",
                        '休憩時間もしくは退勤時間が不適切な値です'
                    );
                    break;
                }
            }
        });

    }

    public function messages()
    {
        return [
            'clock_in.before' => '出勤時間もしくは退勤時間が不適切な値です',
            'clock_out.after' => '出勤時間もしくは退勤時間が不適切な値です',
            'breaks.*.start.before' => '休憩時間が不適切な値です',
            'breaks.*.end.after_or_equal' => '休憩時間が不適切な値です',
            'breaks.*.end.before_or_equal' => '休憩時間もしくは退勤時間が不適切な値です',
            'remarks.required' => '備考を記入してください',
        ];
    }


}
