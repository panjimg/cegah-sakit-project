<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Validator;

class QuizRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'category_id' => ['required', 'integer', 'exists:categories,id'],
            'question' => ['required', 'string', 'max:2000'],
            'explanation' => ['required', 'string', 'max:5000'],
            'status' => ['required', Rule::in(['draft', 'published'])],
            'options' => ['required', 'array', 'min:2', 'max:6'],
            'options.*.option_text' => ['required', 'string', 'max:255', 'distinct'],
            'correct_option' => ['required', 'integer', 'min:0', 'max:5'],
        ];
    }

    public function withValidator(Validator $validator): void
    {
        $validator->after(function (Validator $validator) {
            $options = $this->input('options');
            $correctOption = $this->input('correct_option');

            if (is_array($options) && ! array_key_exists((int) $correctOption, $options)) {
                $validator->errors()->add('correct_option', 'Pilih satu jawaban benar yang tersedia.');
            }
        });
    }
}
