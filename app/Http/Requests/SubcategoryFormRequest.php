<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class SubcategoryFormRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'category_id' => [
                'required',
                'integer'
            ],
            'name' =>[
                'required',
                'string'
            ],
            'slug' =>[
                  'required',
                'string'
            ],
            'description' =>[
                'required',

            ],
            'image' =>[
                  'nullable',
                  'mimes:png,jpg,jpeg'
            ],
            'banner' =>[
                  'nullable',
                  'mimes:png,jpg,jpeg'
            ],
            'meta_title' =>[
                'required',
                'string'
            ],
            'meta_description' =>[
                  'required',
                'string'
            ],
            'meta_keyword' =>[
                  'required',
                'string'
            ]

        ];
    }
}
