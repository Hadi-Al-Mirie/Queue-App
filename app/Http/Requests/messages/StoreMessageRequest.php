<?php

namespace App\Http\Requests\messages;

use App\Models\Conversation;
use Illuminate\Foundation\Http\FormRequest;

class StoreMessageRequest extends FormRequest
{
    public function authorize(): bool
    {
        /** @var Conversation $conversation */
        $conversation = $this->route('conversation');
        return $this->user()?->can('sendMessage', $conversation) ?? false;
    }

    protected function prepareForValidation(): void
    {
        if (is_string($this->input('body'))) {
            $this->merge(['body' => trim($this->input('body'))]);
        }
    }

    public function rules(): array
    {
        return [
            'body' => ['required_without:attachments', 'string', 'max:5000'],
            'attachments' => ['nullable', 'array', 'max:10'],
            'attachments.*' => ['string', 'max:2048'],
        ];
    }

    public function attributes(): array
    {
        return [
            'body' => 'message body',
        ];
    }

    public function messageBody(): ?string
    {
        return $this->validated('body') ?: null;
    }

    public function attachmentPayload(): ?array
    {
        return $this->validated('attachments') ?? null;
    }
}
