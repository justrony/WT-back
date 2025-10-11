<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class GdtRequest extends FormRequest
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
            'cliente'                   => 'required|string|max:255',
            'operacao'                  => 'required|string|max:255',
            'equipamento'               => 'required|string|max:255',
            'configuracao'              => 'nullable|string|max:255',
            'altura_torre'              => 'nullable|numeric|min:0',
            'comprimento_lanca'         => 'nullable|numeric|min:0',
            'comprimento_luffing_jib'   => 'nullable|numeric|min:0',
            'contrapeso'                => 'nullable|numeric|min:0',
            'contrapeso_ballast'        => 'nullable|numeric|min:0',
            'cs_12m_atv'                => 'nullable|string|max:100',
            'cs_14m_atv'                => 'nullable|string|max:100',
            'p4_12m_atv'                => 'nullable|string|max:100',
            'p4_14m_atv'                => 'nullable|string|max:100',
            'p4_12m_dolly_atv'          => 'nullable|string|max:100',
            'equipamento_auxiliar_atv'  => 'nullable|string|max:255',
            'cs_12m_gdt'                => 'nullable|string|max:100',
            'cs_14m_gdt'                => 'nullable|string|max:100',
            'p4_12m_gdt'                => 'nullable|string|max:100',
            'p4_14m_gdt'                => 'nullable|string|max:100',
            'equipamento_auxiliar_mtg'  => 'nullable|string|max:255',
            'cs_12m_mtg'                => 'nullable|string|max:100',
        ];
    }

    public function messages(): array
    {
        return [
            'cliente.required' => 'O campo cliente é obrigatório.',
            'operacao.required' => 'O campo operação é obrigatório.',
            '*.numeric' => 'O campo :attribute deve ser um número.',
            '*.min' => 'O campo :attribute deve ser no mínimo :min.',
        ];
    }
}
