<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreBookRequest extends FormRequest
{
    /**
     * Only librarians may submit book creation requests.
     */
    public function authorize(): bool
    {
        return $this->user() !== null
            && $this->user()->is_librarian === true;
    }

    /**
     * Validate all submitted book information.
     */
    public function rules(): array
    {
        return [
            'title' => [
                'required',
                'string',
                'min:2',
                'max:255',
            ],

            'author' => [
                'required',
                'string',
                'min:2',
                'max:150',
            ],

            'isbn' => [
                'required',
                'string',
                'max:20',
                'unique:books,isbn',
                'regex:/^[0-9Xx-]+$/',
            ],

            'category' => [
                'required',
                'string',
                'max:100',
            ],

            'description' => [
                'nullable',
                'string',
                'max:5000',
            ],

            'total_copies' => [
                'required',
                'integer',
                'min:1',
                'max:10000',
            ],

            'available_copies' => [
                'required',
                'integer',
                'min:0',
                'lte:total_copies',
            ],
        ];
    }

    /**
     * Custom validation messages.
     */
    public function messages(): array
    {
        return [
            'isbn.unique' => 'This ISBN already exists.',
            'isbn.regex' => 'The ISBN may contain only digits, X, and hyphens.',
            'available_copies.lte' =>
                'Available copies cannot exceed total copies.',
        ];
    }
}
