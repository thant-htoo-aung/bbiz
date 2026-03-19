<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Requests\V1\Invoice\InvoiceStoreRequest;
use App\Http\Requests\V1\Invoice\InvoiceUpdateRequest;
use App\Http\Resources\V1\Invoice\InvoiceCollection;
use App\Http\Resources\V1\Invoice\InvoiceResource;
use App\Models\Invoice;
use App\Services\Invoice\InvoiceService;

class InvoiceController extends Controller
{
    public function __construct(private readonly InvoiceService $invoiceService)
    {
        $this->authorizeResource(Invoice::class, 'invoice');
    }

    public function index(): InvoiceCollection
    {
        return new InvoiceCollection($this->invoiceService->all());
    }

    public function store(InvoiceStoreRequest $request): InvoiceResource
    {
        $invoice = $this->invoiceService->create($request->validated());

        return new InvoiceResource($invoice);
    }

    public function show(Invoice $invoice): InvoiceResource
    {
        return new InvoiceResource($invoice);
    }

    public function update(InvoiceUpdateRequest $request, Invoice $invoice): InvoiceResource
    {
        $invoice = $this->invoiceService->update($invoice, $request->validated());

        return new InvoiceResource($invoice);
    }

    public function destroy(Invoice $invoice)
    {
        $this->invoiceService->delete($invoice);

        return response()->noContent();
    }
}

