<?php

namespace App\Http\Requests\Agent;

use App\Models\Agent;
use App\Rules\ImageMimeTypeRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class updateRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     *
     * @return bool
     */
    public function authorize()
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, mixed>
     */
    public function rules()
    {
        $vendorId = $this->routeIs('admin.agent_management.*') ? 0 : auth('vendor')->id();
        $existingEmail = Agent::query()
            ->where('vendor_id', $vendorId)
            ->whereKey($this->input('id'))
            ->value('email');

        return [
            'image' => $this->hasFile('image') ? new ImageMimeTypeRule() : '',

            'username' => [
                'required',
                'max:255',
                Rule::unique('agents')->ignore($this->id),
                'regex:/^\S*$/u'
            ],
            'email' => [
                'required',
                Rule::when($this->input('email') !== $existingEmail, 'email:rfc,dns'),
                Rule::unique('agents')->ignore($this->id)
            ],
        ];
    }
    public function messages()
    {
        return [

            'username.regex' => 'Space are not allowed in the username field.',
        ];
    }
}
