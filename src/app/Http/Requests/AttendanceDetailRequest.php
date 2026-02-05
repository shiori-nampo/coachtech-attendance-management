<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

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
            $clockIn = $this->clock_in;
            $clockOut = $this->clock_out;

            if ($clockIn && $clockOut && $clockIn >= $clockOut) {
                $validator->errors()->add(
                    'clock_time',
                    '出勤時間もしくは退勤時間が不適切な値です'
                );
            }

            if (!empty($this->breaks)) {
                foreach ($this->breaks as $break) {
                    $start = $break['start'] ?? null;
                    $end = $break['end'] ?? null;

                if ($start && ($start < $clockIn || $start > $clockOut)) {
                    $validator->errors()->add(
                        'break_time',
                        '休憩時間が不適切な値です'
                    );
                    break;
                }

                if ($end && $end > $clockOut) {
                    $validator->errors()->add(
                        'break_time',
                        '休憩時間もしくは退勤時間が不適切な値です'
                    );
                    break;
                }
            }
        }
        });
    }

    public function messages()
    {
        return [
            'remarks.required' => '備考を記入してください',
        ];
    }


}
