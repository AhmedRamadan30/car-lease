<?php

namespace App\Http\Requests\Api\LeaseOffer;

use App\Http\Requests\Api\BaseRequest;

class StoreLeaseOfferRequest extends BaseRequest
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
            'vehicle_id' => 'required|exists:vehicles,id',
            'term_months' => 'required|integer|min:6|max:72',
            'apr' => 'required|numeric|min:0|max:100',
            'down_payment' => 'required|numeric|min:0',
            'acquisition_fee' => 'required|numeric|min:0',
            'residual_value' => 'required|numeric|min:0',
            'mileage_limit' => 'required|integer|min:1000',
        ];
    }

    /**
     * Get custom messages for validator errors.
     */
    public function messages(): array
    {
        return [
            'vehicle_id.required' => 'Vehicle is required',
            'vehicle_id.exists' => 'Selected vehicle does not exist',
            'user_id.required' => 'User is required',
            'user_id.exists' => 'Selected user does not exist',
            'term_months.required' => 'Lease term is required',
            'term_months.integer' => 'Lease term must be a valid number',
            'term_months.min' => 'Lease term must be at least 12 months',
            'term_months.max' => 'Lease term cannot exceed 72 months',
            'apr.required' => 'APR is required',
            'apr.numeric' => 'APR must be a valid number',
            'apr.min' => 'APR cannot be negative',
            'apr.max' => 'APR cannot exceed 100%',
            'down_payment.required' => 'Down payment is required',
            'down_payment.numeric' => 'Down payment must be a valid number',
            'down_payment.min' => 'Down payment cannot be negative',
            'acquisition_fee.required' => 'Acquisition fee is required',
            'acquisition_fee.numeric' => 'Acquisition fee must be a valid number',
            'acquisition_fee.min' => 'Acquisition fee cannot be negative',
            'residual_value.required' => 'Residual value is required',
            'residual_value.numeric' => 'Residual value must be a valid number',
            'residual_value.min' => 'Residual value cannot be negative',
            'mileage_limit.required' => 'Mileage limit is required',
            'mileage_limit.integer' => 'Mileage limit must be a valid number',
            'mileage_limit.min' => 'Mileage limit must be at least 1000',
        ];
    }
}
