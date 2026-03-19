<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Requests\V1\Customer\CustomerStoreRequest;
use App\Http\Requests\V1\Customer\CustomerUpdateRequest;
use App\Http\Resources\V1\Customer\CustomerCollection;
use App\Http\Resources\V1\Customer\CustomerResource;
use App\Models\Customer;
use App\Services\Customer\CustomerService;

class CustomerController extends Controller
{
    public function __construct(private readonly CustomerService $customerService)
    {
        $this->authorizeResource(Customer::class, 'customer');
    }

    public function index(): CustomerCollection
    {
        return new CustomerCollection($this->customerService->all());
    }

    public function store(CustomerStoreRequest $request): CustomerResource
    {
        $customer = $this->customerService->create($request->validated());

        return new CustomerResource($customer);
    }

    public function show(Customer $customer): CustomerResource
    {
        return new CustomerResource($customer);
    }

    public function update(CustomerUpdateRequest $request, Customer $customer): CustomerResource
    {
        $customer = $this->customerService->update($customer, $request->validated());

        return new CustomerResource($customer);
    }

    public function destroy(Customer $customer)
    {
        $this->customerService->delete($customer);

        return response()->noContent();
    }
}
