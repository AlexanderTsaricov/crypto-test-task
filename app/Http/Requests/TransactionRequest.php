<?php

namespace App\Http\Requests;

use Carbon\Carbon;
use Illuminate\Foundation\Http\FormRequest;
use Laravel\Sanctum\PersonalAccessToken;

class TransactionRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        $token = PersonalAccessToken::findToken($this->bearerToken());
        if (!$token) {
            return false;
        }
        if ($token->expires_at && Carbon::now()->greaterThan($token->expires_at)) {
            return false;
        }
        if (!$token->can('use-api')) {
            return false;
        }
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
            'user_id' => ['required', 'numeric'],
            'money_change' => ['required', 'numeric'],
        ];
    }
}
