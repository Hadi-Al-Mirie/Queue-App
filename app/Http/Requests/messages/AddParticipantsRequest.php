<?php

namespace App\Http\Requests\messages;

use App\Models\Conversation;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Auth;

class AddParticipantsRequest extends FormRequest
{
    public function authorize(): bool
    {
        /** @var Conversation $conversation */
        $conversation = $this->route('conversation');
        return $this->user()?->can('addParticipants', $conversation) ?? false;
    }

    protected function prepareForValidation(): void
    {
        $participants = collect($this->input('participants', []))
            ->filter(fn($v) => is_numeric($v))
            ->map(fn($v) => (int) $v)
            ->unique()
            ->values()
            ->all();

        $this->merge([
            'participants' => $participants,
        ]);
    }

    public function rules(): array
    {
        return [
            'participants' => ['required', 'array', 'min:1'],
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
            'participants.min' => 'Please choose at least one user to add.',
            'participants.*.not_in' => 'You cannot add yourself.',
        ];
    }

    public function withValidator($validator): void
    {
        $validator->after(function ($v) {
            /** @var Conversation $conversation */
            $conversation = $this->route('conversation');
            if (!$conversation->is_group) {
                $v->errors()->add('participants', 'Participants can only be added to group conversations.');
                return;
            }
            $existingIds = $conversation->participants()->pluck('users.id')->all();
            $incoming = $this->input('participants', []);
            $already = array_values(array_intersect($incoming, $existingIds));
            if (!empty($already)) {
                $v->errors()->add('participants', 'Some users are already participants: ' . implode(', ', $already));
            }
        });
    }

    public function participants(): array
    {
        return collect($this->validated('participants', []))
            ->map(fn($id) => (int) $id)
            ->values()
            ->all();
    }
}
