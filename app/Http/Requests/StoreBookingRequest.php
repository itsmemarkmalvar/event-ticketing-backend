<?php

namespace App\Http\Requests;

use App\Models\Event;
use Illuminate\Foundation\Http\FormRequest;

class StoreBookingRequest extends FormRequest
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
     */
    public function rules(): array
    {
        return [
            'event_id' => 'required|integer|exists:events,id',
            'customer_name' => 'required|string|max:255',
            'customer_email' => 'required|email|max:255',
            'ticket_quantity' => 'required|integer|min:1',
        ];
    }

    /**
     * Configure the validator instance.
     */
    public function withValidator($validator): void
    {
        $validator->after(function ($validator) {
            if ($validator->errors()->isNotEmpty()) {
                return;
            }

            $event = Event::find($this->event_id);

            if (!$event) {
                return;
            }

            // Check if the event date is in the past
            if ($event->date->isPast() && !$event->date->isToday()) {
                $validator->errors()->add(
                    'event_id',
                    'Cannot book tickets for a past event.'
                );
            }

            // Check if enough tickets are available
            if ($this->ticket_quantity > $event->available_tickets) {
                $validator->errors()->add(
                    'ticket_quantity',
                    'Requested quantity exceeds available tickets. Only ' . $event->available_tickets . ' tickets remaining.'
                );
            }
        });
    }

    /**
     * Get custom messages for validator errors.
     */
    public function messages(): array
    {
        return [
            'event_id.required' => 'Please select an event.',
            'event_id.exists' => 'The selected event does not exist.',
            'customer_name.required' => 'Please enter your name.',
            'customer_email.required' => 'Please enter your email address.',
            'customer_email.email' => 'Please enter a valid email address.',
            'ticket_quantity.required' => 'Please specify the number of tickets.',
            'ticket_quantity.min' => 'You must book at least 1 ticket.',
        ];
    }
}
