<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Requests\V1\Item\ItemStoreRequest;
use App\Http\Requests\V1\Item\ItemUpdateRequest;
use App\Http\Resources\V1\Item\ItemCollection;
use App\Http\Resources\V1\Item\ItemResource;
use App\Models\Item;
use App\Services\Item\ItemService;

class ItemController extends Controller
{
    public function __construct(private readonly ItemService $itemService)
    {
        $this->authorizeResource(Item::class, 'item');
    }

    public function index(): ItemCollection
    {
        return new ItemCollection($this->itemService->all());
    }

    public function store(ItemStoreRequest $request): ItemResource
    {
        $item = $this->itemService->create($request->validated());

        return new ItemResource($item);
    }

    public function show(Item $item): ItemResource
    {
        return new ItemResource($item);
    }

    public function update(ItemUpdateRequest $request, Item $item): ItemResource
    {
        $item = $this->itemService->update($item, $request->validated());

        return new ItemResource($item);
    }

    public function destroy(Item $item)
    {
        $this->itemService->delete($item);

        return response()->noContent();
    }
}
