<?php
namespace App\Http\Requests;
use App\Validators\TrainingValidator;
use Illuminate\Foundation\Http\FormRequest;
class StoreTrainingRequest extends FormRequest
{
    public function authorize(): bool { return true; }
    public function rules(): array { return app(TrainingValidator::class)->rules(); }
    public function messages(): array { return app(TrainingValidator::class)->messages(); }
}
