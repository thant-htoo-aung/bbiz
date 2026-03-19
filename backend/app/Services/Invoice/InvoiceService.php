<?php

namespace App\Services\Invoice;

use App\Models\Invoice;
use App\Repositories\Invoice\InvoiceRepository;
use Illuminate\Support\Collection;

class InvoiceService
{
    public function __construct(private readonly InvoiceRepository $invoiceRepository) {}

    public function all(): Collection
    {
        return $this->invoiceRepository->all();
    }

    public function create(array $data): Invoice
    {
        return $this->invoiceRepository->create($data);
    }

    public function update(Invoice $invoice, array $data): Invoice
    {
        return $this->invoiceRepository->update($invoice, $data);
    }

    public function delete(Invoice $invoice): void
    {
        $this->invoiceRepository->delete($invoice);
    }
}

