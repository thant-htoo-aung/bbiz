<?php

namespace App\Services\Tracking;

use App\Models\Tracking;
use App\Repositories\Tracking\TrackingRepository;
use Illuminate\Support\Arr;
use Illuminate\Support\Collection;

class TrackingService
{
    public function __construct(private readonly TrackingRepository $trackingRepository) {}

    public function all(): Collection
    {
        return $this->trackingRepository->all();
    }

    public function create(array $data): Tracking
    {
        $items = $data['items'] ?? [];
        $tracking = $this->trackingRepository->create(Arr::except($data, ['items']));

        $this->syncItems($tracking, $items);

        return $tracking->load(['car', 'driver', 'items']);
    }

    public function update(Tracking $tracking, array $data): Tracking
    {
        $items = $data['items'] ?? null;
        $tracking = $this->trackingRepository->update($tracking, Arr::except($data, ['items']));

        if (is_array($items)) {
            $this->syncItems($tracking, $items);
        }

        return $tracking->load(['car', 'driver', 'items']);
    }

    public function delete(Tracking $tracking): void
    {
        $this->trackingRepository->delete($tracking);
    }

    private function syncItems(Tracking $tracking, array $items): void
    {
        $sync = [];
        foreach ($items as $row) {
            $itemId = $row['item_id'] ?? null;
            if (! $itemId) {
                continue;
            }
            $sync[(int) $itemId] = [
                'quantity' => (int) ($row['quantity'] ?? 1),
            ];
        }

        $tracking->items()->sync($sync);
    }
}
