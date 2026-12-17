<?php
namespace App\Validators;
class TrainingValidator
{
    public function rules(): array
    {
        return [
            'title' => ['required','string','max:120'],
            'training_type' => ['required','in:Силове,Кардіо,Розтяжка,Інше'],
            'training_date' => ['required','date','before_or_equal:today'],
            'duration_minutes' => ['required','integer','min:1','max:600'],
            'sets' => ['nullable','integer','min:1','max:100'],
            'repetitions' => ['nullable','integer','min:1','max:1000'],
            'notes' => ['nullable','string','max:1000']
        ];
    }
    public function messages(): array
    {
        return [
            'title.required' => 'Вкажіть назву тренування.',
            'training_type.required' => 'Оберіть тип тренування.',
            'training_date.required' => 'Вкажіть дату тренування.',
            'training_date.before_or_equal' => 'Дата не може бути в майбутньому.',
            'duration_minutes.required' => 'Вкажіть тривалість тренування.',
            'duration_minutes.min' => 'Тривалість має бути більшою за 0.'
        ];
    }
}
