<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreTrainingConfiguration extends FormRequest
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
     * @return array<string, mixed>
     */
    public function rules()
    {
        return [
            'training_year_id'=>'required|exists:training_years,id',
            'training_id'=>'required|exists:trainings,id',
            'total_trainee'=>'required|numeric',
            'duration'=>'required|numeric',
            'start_date'=>'required|date|before:end_date',
            'end_date'=>'required|date|after:start_date',
            'has_phase'=>'sometimes|required',
            'phase'=>'required_with:has_phase|array|exclude_without:has_phase',
            'phase.*.training_phase_id'=>'required|not_in:0', 
            'phase.*.number_of_trainee'=>'required|numeric', 
            'phase.*.start_date'=>'required|date', 
            'phase.*.end_date'=>'required|date',
            'has_session'=>'sometimes|required',
            'session'=>'required_with:has_session|array|exclude_without:has_session',
            'session.*.training_session_id'=>'required|not_in:0',
            'session.*.start_date'=>'required|date',
            'session.*.end_date'=>'required|date',
            'has_allowance'=>'sometimes|required',
            'has_parade_state'=>'sometimes|required',
            'has_grading'=>'sometimes|required',
            'has_certification'=>'sometimes|required',
            'invitation_option'=>'required',
            'enrollment_option'=>'required',
            'member_category'=>'sometimes|array|nullable',
            'member_type'=>'sometimes|array|nullable',
            'gender'=>'sometimes|array|nullable',
            'height'=>'array|nullable',
            'age'=>'array|nullable',
            'height'=>'array|nullable',
            'weight'=>'array|nullable',
            'education'=>'array|nullable',
        ];
    }


    public function messages(){

        return [
        'training_id.required'=>'Please Select Valid Training',
        'total_trainee.required'=>'Please provide Total Number of Trainee',
        '*.numeric'=>'Please provide numerical value',
        'duration.required'=>'Please provide Total Training Duration (In days)',
        'phase.*.training_phase_id.*'=>'Please select valid Phase',
        'phase.*.number_of_trainee.*'=>'Please provide a  valid number',
        'phase.*.start_date.*'=>'Please provide a  valid date',
        'phase.*.end_date.*'=>'Please provide a  valid date',
        'session.*.training_session_id.*'=>'Please select valid Session',
        'session.*.start_date.*'=>'Please provide a  valid date',
        'session.*.end_date.*'=>'Please provide a  valid date',

        ];
    }
}
