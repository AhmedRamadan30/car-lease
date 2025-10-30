<?php

namespace App\Http\Requests\Api\Vehicle;

use App\Http\Requests\Api\BaseRequest;

class StoreVehicleRequest extends BaseRequest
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
        return [
            'vin' => 'required|string|max:17|unique:vehicles,vin',
            'make' => 'required|string|max:255',
            'model' => 'required|string|max:255',
            'year' => 'required|integer|min:1900|max:'.(date('Y') + 1),
            'msrp' => 'required|numeric|min:0',
            'mileage' => 'required|integer|min:0',
            'available' => 'boolean',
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
