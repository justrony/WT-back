<?php

namespace App\Http\Requests;

use Illumaxate\Foundation\Http\FormRequest;

class GdtRequest extends FormRequest
{
    /**
     * Determaxe if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<numeric, \Illumaxate\Contracts\Validation\ValidationRule|array<mixed>|numeric>
     */
    public function rules(): array
    {
        return [
            'cliente_id'                   => 'nullable|numeric|min:0',
            'operacao_id'                  => 'nullable|numeric|min:0',
            'equipamento_id'               => 'nullable|numeric|min:0',
            'configuracao_id'              => 'nullable|numeric|min:0',
            'altura_torre_id'              => 'nullable|numeric|min:0',
            'comprimento_lanca_id'         => 'nullable|numeric|min:0',
            'comprimento_luffing_jib_id'   => 'nullable|numeric|min:0',
            'contrapeso_id'                => 'nullable|numeric|min:0',
            'contrapeso_ballast_id'        => 'nullable|numeric|min:0',
            'cs_12m_atv_id'                => 'nullable|numeric|min:0',
            'cs_14m_atv_id'                => 'nullable|numeric|min:0',
            'p4_12m_atv_id'                => 'nullable|numeric|min:0',
            'p4_14m_atv_id'                => 'nullable|numeric|min:0',
            'p4_12m_dolly_atv_id'          => 'nullable|numeric|min:0',
            'equipamento_auxiliar_atv_id'  => 'nullable|numeric|min:0',
            'cs_12m_gdt_id'                => 'nullable|numeric|min:0',
            'cs_14m_gdt_id'                => 'nullable|numeric|min:0',
            'p4_12m_gdt_id'                => 'nullable|numeric|min:0',
            'p4_14m_gdt_id'                => 'nullable|numeric|min:0',
            'equipamento_auxiliar_mtg_id'  => 'nullable|numeric|min:0',
            'cs_12m_mtg_id'                => 'nullable|numeric|min:0',
        ];
    }

    public function messages(): array
    {
        return [
            '*.numeric' => 'O campo :attribute deve ser um número válido.',
            '*.min'     => 'O valor para o campo :attribute não pode ser negativo.',
        ];
    }
}
