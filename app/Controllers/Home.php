<?php

namespace App\Controllers;

use App\Models\FridgeModel;

class Home extends BaseController
{
    // Fridges unchecked longer than this are flagged as stale.
    private const STALE_HOURS = 6;

    public function index(): string
    {
        $model   = new FridgeModel();
        $raw     = $model->where('active', 1)->orderBy('name')->findAll();
        $fridges = array_map([$this, 'decorateFridge'], $raw);

        return view('home/index', [
            'title'          => 'Status Board',
            'fridges'        => $fridges,
            'attentionCount' => count(array_filter($fridges, fn($f) => $f['needs_attention'])),
        ]);
    }

    private function decorateFridge(array $fridge): array
    {
        $isStale = $this->isStale($fridge['last_checked_at']);

        $statusNeedsAttention = in_array($fridge['status'], ['empty', 'needs_cleaning', 'out_of_order'], true);

        $fridge['is_stale']        = $isStale;
        $fridge['needs_attention'] = $statusNeedsAttention || $isStale;
        $fridge['time_since_check'] = timeSince($fridge['last_checked_at']);

        return $fridge;
    }

    private function isStale(?string $lastCheckedAt): bool
    {
        if ($lastCheckedAt === null) {
            return true;
        }
        $threshold = new \DateTime('-' . self::STALE_HOURS . ' hours');
        $checked   = new \DateTime($lastCheckedAt);
        return $checked < $threshold;
    }


}
