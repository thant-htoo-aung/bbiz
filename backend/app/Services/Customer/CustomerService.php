<?php

namespace App\Services\Customer;

use App\Models\Customer;
use App\Repositories\Customer\CustomerRepository;
use Illuminate\Support\Collection;

class CustomerService
{
    public function __construct(private readonly CustomerRepository $customerRepository)
    {
    }

    public function all(): Collection
    {
        return $this->customerRepository->all();
    }

    public function create(array $data): Customer
    {
        return $this->customerRepository->create($data);
    }

    public function update(Customer $customer, array $data): Customer
    {
        return $this->customerRepository->update($customer, $data);
    }

    public function delete(Customer $customer): void
    {
        $this->customerRepository->delete($customer);
    }
}

