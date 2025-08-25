<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class CategoryRequest extends FormRequest
{
    public function authorize(): bool
    {
        // Ajuste conforme sua regra de autorização
        return true;
    }

    public function rules(): array
    {
        // Regras variam conforme o verbo HTTP
        if ($this->isMethod('post')) {
            // CREATE
            return [
                'user_id'     => ['required','integer','exists:users,id'],
                'title'       => ['required','string','max:150'],
                'description' => ['nullable','string','max:2000'],
            ];
        }

        // UPDATE (PUT/PATCH)
        return [
            'user_id'     => ['sometimes','required','integer','exists:users,id'],
            'title'       => ['sometimes','required','string','max:150'],
            'description' => ['nullable','string','max:2000'],
        ];
    }

    protected function prepareForValidation(): void
    {
        // Se não vier user_id e houver usuário autenticado, usar o id logado
        if (!$this->has('user_id') && auth()->check()) {
            $this->merge(['user_id' => auth()->id()]);
        }

        // Sanitização simples das strings
        $title = $this->input('title');
        $description = $this->input('description');

        if (is_string($title)) {
            $this->merge(['title' => trim($title)]);
        }
        if (is_string($description)) {
            $this->merge(['description' => trim($description)]);
        }
    }

    public function attributes(): array
    {
        // Nomes amigáveis para mensagens de erro
        return [
            'user_id'     => 'usuário',
            'title'       => 'título',
            'description' => 'descrição',
        ];
    }

    public function messages(): array
    {
        // Mensagens opcionais (customize à vontade)
        return [
            'user_id.required' => 'O campo usuário é obrigatório.',
            'user_id.exists'   => 'O usuário informado não existe.',
            'title.required'   => 'Informe o título da categoria.',
            'title.max'        => 'O título deve ter no máximo :max caracteres.',
            'description.max'  => 'A descrição deve ter no máximo :max caracteres.',
        ];
    }
}
