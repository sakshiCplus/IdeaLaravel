<?php

declare(strict_types=1);

namespace App\Http\Requests;

use App\IdeaStatus;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreIdeaRequest extends FormRequest
{
  public function authorize(): bool
  {
    return true;
  }

  public function rules(): array
  {
    return [
      'title' => ['required', 'string', 'min:10', 'max:255'],
      'description' => ['required', 'string', 'min:5'],
      'status' => ['required', Rule::enum(IdeaStatus::class)],
      'links' => ['nullable', 'array'],
      'links.*' => ['url', 'min:10', 'max:255'],
      'steps' => ['nullable', 'array'],
      'steps.*' => ['string', 'min:10', 'max:255'],
      'image' => ['nullable', 'image', 'max:5120'],
    ];
  }
}
