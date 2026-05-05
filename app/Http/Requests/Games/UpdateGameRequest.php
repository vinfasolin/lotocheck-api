<?php

namespace App\Http\Requests\Games;

use App\Enums\LotteryTypeEnum;
use App\Services\Lottery\LotteryRuleFactory;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Validator;
use Throwable;

class UpdateGameRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'lottery_type' => ['sometimes', Rule::enum(LotteryTypeEnum::class)],
            'name' => ['sometimes', 'string', 'min:2', 'max:120'],
            'numbers' => ['sometimes', 'array'],
            'numbers.*' => ['required_with:numbers'],
            'use_mirror' => ['sometimes', 'boolean'],
            'notify_by_email' => ['sometimes', 'boolean'],
            'alert_email' => ['nullable', 'email', 'max:180'],
            'is_active' => ['sometimes', 'boolean'],
        ];
    }

    public function withValidator(Validator $validator): void
    {
        $validator->after(function (Validator $validator): void {
            if ($validator->errors()->isNotEmpty() || ! $this->has('numbers')) {
                return;
            }

            try {
                $game = $this->route('game');
                $type = LotteryTypeEnum::from($this->input('lottery_type', $game?->lottery_type?->value));
                $rule = app(LotteryRuleFactory::class)->make($type);

                $rule->validateNumbers($this->input('numbers', []));
            } catch (Throwable $exception) {
                $validator->errors()->add('numbers', $exception->getMessage());
            }
        });
    }
}