<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class DiseaseRequest extends FormRequest
{
    protected function prepareForValidation(): void
    {
        $rawReferences = $this->input('references_text');

        if (is_string($rawReferences)) {
            $references = preg_split('/\R/u', $rawReferences) ?: [];
            $this->merge([
                'references' => array_values(array_filter(array_map('trim', $references))),
            ]);
        }
    }

    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $disease = $this->route('disease');

        return [
            'category_id' => ['required', 'integer', 'exists:categories,id'],
            'name' => ['required', 'string', 'max:180'],
            'slug' => ['required', 'string', 'max:200', 'regex:/^[a-z0-9]+(?:-[a-z0-9]+)*$/', Rule::unique('diseases', 'slug')->ignore($disease)],
            'summary' => ['required', 'string', 'max:5000'],
            'causes' => ['nullable', 'string', 'max:10000'],
            'transmission' => ['nullable', 'string', 'max:10000'],
            'symptoms' => ['nullable', 'string', 'max:10000'],
            'risk_groups' => ['nullable', 'string', 'max:10000'],
            'when_to_see_doctor' => ['nullable', 'string', 'max:10000'],
            'urgency_level' => ['required', Rule::in(['rendah', 'sedang', 'tinggi'])],
            'status' => ['required', Rule::in(['draft', 'published'])],
            'references' => ['nullable', 'array', 'max:20'],
            'references.*' => ['required', 'string', 'max:500'],
            'image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:3072'],
        ];
    }
}
