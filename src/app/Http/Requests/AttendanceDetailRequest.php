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
            'clock_in' => ['required','date_format:H:i'],
            'clock_out' => ['required','date_format:H:i','after:clock_in'],
            'breaks.*.start' => ['nullable','date_format:H:i'],
            'breaks.*.end' => ['nullable','date_format:H:i','after:breaks.*.start'],
            'remarks' => ['required'],
        ];
    }


    public function withValidator($validator)
    {
        $validator->after(function ($validator) {

            if ($validator->errors()->any()) {
                return;
            }

            if (!$this->clock_in || !$this->clock_out) return;

            try {
            $clockIn = Carbon::createFromFormat('H:i', $this->clock_in);
            $clockOut = Carbon::createFromFormat('H:i', $this->clock_out);

            foreach ($this->breaks ?? []  as $index => $break) {
                if (empty($break['start']) || empty($break['end'])) continue;

                $start = Carbon::createFromFormat('H:i', $break['start']);
                $end = Carbon::createFromFormat('H:i', $break['end']);

                if ($start->lt($clockIn) || $start->gt($clockOut)) {
                    $validator->errors()->add("breaks.{$index}.start", '休憩時間が不適切な値です');
                }

                if ($end->gt($clockOut)) {
                    $validator->errors()->add("breaks.{$index}.end", '休憩時間もしくは退勤時間が不適切な値です');
                }
        }
            }  catch (\Exception $e) {

        }
        });

    }

    public function messages()
    {
        return [
            'clock_out.after' => '出勤時間もしくは退勤時間が不適切な値です',
            'breaks.*.end.after' => '休憩時間が不適切な値です',
            'breaks.*.end.before_or_equal' => '休憩時間もしくは退勤時間が不適切な値です',
            'remarks.required' => '備考を記入してください',
        ];
    }


}
