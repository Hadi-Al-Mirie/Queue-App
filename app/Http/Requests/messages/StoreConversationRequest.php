<?php

namespace App\Http\Requests\messages;

use App\Models\Conversation;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;

class StoreConversationRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->can('create', Conversation::class) ?? false;
    }

    /**
     * Normalize booleans and clean the participants array before rules run.
     */
    protected function prepareForValidation(): void
    {
        $isGroup = $this->boolean('is_group');

        $participants = collect($this->input('participants', []))
            ->filter(fn($v) => is_numeric($v))
            ->map(fn($v) => (int) $v)
            ->unique()
            ->values()
            ->all();

        $title = $isGroup ? ($this->input('title') ?? null) : null;

        $this->merge([
            'is_group' => $isGroup,
            'participants' => $participants,
            'title' => $title,
        ]);
    }

    public function rules(): array
    {
        return [
            'is_group' => ['required', 'boolean'],

            'title' => [
                Rule::requiredIf(fn() => $this->boolean('is_group')),
                'nullable',
                'string',
                'max:255',
            ],

            'participants' => ['required', 'array', Rule::when($this->boolean('is_group'), ['min:1'], ['size:1'])],
            'participants.*' => [
                'integer',
                'distinct',
                'exists:users,id',
                'not_in:' . Auth::id(),
            ],
        ];
    }

    public function messages(): array
    {
        return [
            'participants.size' => 'A 1-to-1 conversation must include exactly one other user.',
            'participants.min' => 'Please choose at least one participant.',
            'title.required' => 'A title is required for group conversations.',
            'participants.*.not_in' => 'You cannot add yourself as a participant.',
        ];
    }

    public function withValidator($validator): void
    {
        $validator->after(function ($v) {
            if ($this->boolean('is_group')) {
                return;
            }

            $recipientId = (int) ($this->input('participants.0') ?? 0);
            if ($recipientId <= 0) {
                return;
            }

            $exists = Conversation::query()
                ->where('is_group', false)
                ->whereHas('participants', fn($q) => $q->whereKey(Auth::id()))
                ->whereHas('participants', fn($q) => $q->whereKey($recipientId))
                ->exists();

            if ($exists) {
                $v->errors()->add('participants', 'A 1-to-1 conversation with this user already exists.');
            }
        });
    }

    /**
     * Convenience helpers the controller can use.
     */
    public function participants(): array
    {
        return collect($this->validated('participants', []))
            ->map(fn($id) => (int) $id)
            ->values()
            ->all();
    }

    public function isGroup(): bool
    {
        return (bool) $this->validated('is_group');
    }

    public function title(): ?string
    {
        return $this->validated('title') ?: null;
    }
}