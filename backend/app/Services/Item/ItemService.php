<?php

namespace App\Services\Item;

use App\Models\Item;
use App\Repositories\Item\ItemRepository;
use Illuminate\Support\Collection;

class ItemService
{
    public function __construct(private readonly ItemRepository $itemRepository)
    {
    }

    public function all(): Collection
    {
        return $this->itemRepository->all();
    }

    public function create(array $data): Item
    {
        return $this->itemRepository->create($data);
    }

    public function update(Item $item, array $data): Item
    {
        return $this->itemRepository->update($item, $data);
    }

    public function delete(Item $item): void
    {
        $this->itemRepository->delete($item);
    }
}

