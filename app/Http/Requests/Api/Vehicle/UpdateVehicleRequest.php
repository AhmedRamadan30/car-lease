<?php

namespace App\Http\Requests\Api\Vehicle;

use App\Http\Requests\Api\BaseRequest;
use Illuminate\Validation\Rule;

class UpdateVehicleRequest extends BaseRequest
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
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        $vehicleId = $this->route('id');

        return [
            'vin' => [
                'sometimes',
                'required',
                'string',
                'max:17',
                Rule::unique('vehicles', 'vin')->ignore($vehicleId),
            ],
            'make' => 'sometimes|required|string|max:255',
            'model' => 'sometimes|required|string|max:255',
            'year' => 'sometimes|required|integer|min:1900|max:'.(date('Y') + 1),
            'msrp' => 'sometimes|required|numeric|min:0',
            'mileage' => 'sometimes|required|integer|min:0',
            'available' => 'sometimes|boolean',
        ];
    }

    /**
     * Get custom messages for validator errors.
     */
    public function messages(): array
    {
        return [
            'vin.required' => 'VIN is required',
            'vin.unique' => 'This VIN already exists',
            'vin.max' => 'VIN must not exceed 17 characters',
            'make.required' => 'Vehicle make is required',
            'model.required' => 'Vehicle model is required',
            'year.required' => 'Vehicle year is required',
            'year.integer' => 'Year must be a valid integer',
            'year.min' => 'Year must be 1900 or later',
            'year.max' => 'Year cannot be more than next year',
            'msrp.required' => 'MSRP is required',
            'msrp.numeric' => 'MSRP must be a valid number',
            'msrp.min' => 'MSRP must be at least 0',
            'mileage.required' => 'Mileage is required',
            'mileage.integer' => 'Mileage must be a valid integer',
            'mileage.min' => 'Mileage must be at least 0',
            'available.boolean' => 'Available must be true or false',
        ];
    }
}
