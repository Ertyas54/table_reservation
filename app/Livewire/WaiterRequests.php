<?php

namespace App\Livewire;

use App\Models\Booking;
use App\Models\RestaurantTable;
use Illuminate\Support\Facades\DB;
use Livewire\Component;

class WaiterRequests extends Component
{
    public function mount(): void
    {
        if (!auth()->user()?->isWaiter()) {
            abort(403, 'Доступ только для официантов');
        }
    }

    public function markServed(string $groupId): void
    {
        $user = auth()->user();
        if (!$user->isWaiter()) abort(403);

        $bookings = Booking::forGroup($groupId)->with('table')->get();
        if ($bookings->isEmpty()) {
            session()->flash('error', 'Заявка не найдена');
            return;
        }

        foreach ($bookings as $b) {
            if (!$user->coversHall($b->restaurant_id, $b->table->location)) {
                abort(403);
            }
        }

        Booking::forGroup($groupId)->update([
            'served_at' => now(),
            'served_by' => $user->id,
        ]);

        session()->flash('message', 'Заявка закрыта');
    }

    public function render()
    {
        $user = auth()->user();

        $rows = DB::table('waiter_halls')
            ->where('user_id', $user->id)
            ->get();

        if ($rows->isEmpty()) {
            return view('livewire.waiter-requests', [
                'groups'    => collect(),
                'openCount' => 0,
                'totalCount' => 0,
            ]);
        }

        $tableIds = [];
        foreach ($rows->groupBy('restaurant_id') as $restaurantId => $restHalls) {
            $halls = $restHalls->pluck('hall')->toArray();
            $ids = RestaurantTable::where('restaurant_id', $restaurantId)
                ->whereIn('location', $halls)
                ->pluck('id')
                ->toArray();
            $tableIds = array_merge($tableIds, $ids);
        }

        if (empty($tableIds)) {
            return view('livewire.waiter-requests', [
                'groups'    => collect(),
                'openCount' => 0,
                'totalCount' => 0,
            ]);
        }

        $now = now();

        $allBookings = Booking::whereIn('table_id', $tableIds)
            ->where('status', 'approved')
            ->whereDate('booking_date', '>=', now()->subDay()->toDateString())
            ->with(['restaurant', 'table', 'slot', 'user'])
            ->get()
            ->filter(function ($b) use ($now) {
                $end = \Carbon\Carbon::parse($b->booking_date->format('Y-m-d') . ' ' . $b->slot->end_time);
                return $end->greaterThanOrEqualTo($now);
            })
            ->sortBy(function ($b) {
                return ($b->served_at ? '1' : '0') . '_' . $b->booking_date->format('Y-m-d');
            })
            ->values();

        $groups     = $allBookings->groupBy('group_id');
        $openCount  = $allBookings->filter(fn($b) => $b->served_at === null)->groupBy('group_id')->count();
        $totalCount = $groups->count();

        return view('livewire.waiter-requests', [
            'groups'     => $groups,
            'openCount'  => $openCount,
            'totalCount' => $totalCount,
        ]);
    }}
