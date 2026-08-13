<?php

namespace App\Http\Requests\Backend\GroupPhoto;

use Illuminate\Foundation\Http\FormRequest;
use App\Models\FileUploadMaxSize;
class StoreGroupPhoto extends FormRequest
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
        $size=FileUploadMaxSize::where('status',1)->pluck('size')->first();
        return [
            'training_id'=>'required|exists:crttrainings,id',
          'file' => 'required|file|mimes:jpeg,jpg|max:'.$size,
        ];
    }
}
