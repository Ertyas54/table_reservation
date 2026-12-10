<?php

namespace App\Livewire\Restaurants;

use App\Models\Restaurant;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Livewire\Component;

class ManageManagers extends Component
{
    public Restaurant $restaurant;

    public string $email = '';
    public ?string $flashMessage = null;
    public ?string $flashError = null;

    public string $waiterEmail = '';
    public string $waiterHall = '';

    public function mount(Restaurant $restaurant): void
    {
        $user = auth()->user();
        if (!$user->isAdmin() && !$user->ownsRestaurant($restaurant)) {
            abort(403);
        }
        $this->restaurant = $restaurant;
    }

    private function ensureCanManage(): void
    {
        $user = auth()->user();
        if (!$user->isAdmin() && !$user->ownsRestaurant($this->restaurant)) {
            abort(403);
        }
    }

    public function addByEmail(): void
    {
        $this->ensureCanManage();
        $this->flashMessage = null;
        $this->flashError = null;

        $this->validate(
            ['email' => 'required|email'],
            ['email.required' => 'Введите email', 'email.email' => 'Некорректный email']
        );

        $email = mb_strtolower(trim($this->email));
        $candidate = User::whereRaw('LOWER(email) = ?', [$email])->first();

        if (!$candidate) {
            $this->flashError = 'Пользователь с такой почтой не зарегистрирован';
            return;
        }

        if ($candidate->id === auth()->id()) {
            $this->flashError = 'Нельзя назначить себя менеджером';
            return;
        }

        if ($candidate->isAdmin()) {
            $this->flashError = 'Пользователь с ролью «Администратор» не может быть менеджером';
            return;
        }

        if ($candidate->isOwner()) {
            $this->flashError = 'Пользователь с ролью «Владелец ресторана» не может быть менеджером';
            return;
        }

        $alreadyManager = DB::table('restaurant_user')
            ->where('restaurant_id', $this->restaurant->id)
            ->where('user_id', $candidate->id)
            ->where('role', 'manager')
            ->exists();

        if ($alreadyManager) {
            $this->flashError = 'Этот пользователь уже управляет рестораном';
            return;
        }

        DB::transaction(function () use ($candidate) {
            if ($candidate->role === 'client') {
                $candidate->update(['role' => 'manager']);
            }

            DB::table('restaurant_user')->insert([
                'restaurant_id' => $this->restaurant->id,
                'user_id'       => $candidate->id,
                'role'          => 'manager',
                'created_at'    => now(),
                'updated_at'    => now(),
            ]);
        });

        $this->flashMessage = 'Пользователь ' . $candidate->first_name . ' ' . $candidate->last_name . ' назначен менеджером';
        $this->email = '';
    }

    public function addWaiter(): void
    {
        $this->ensureCanManage();
        $this->flashMessage = null;
        $this->flashError = null;

        $this->validate([
            'waiterEmail' => 'required|email',
            'waiterHall'  => 'required|string|max:50',
        ], [
            'waiterEmail.required' => 'Введите email',
            'waiterEmail.email'    => 'Некорректный email',
            'waiterHall.required'  => 'Выберите зал',
        ]);

        $email = mb_strtolower(trim($this->waiterEmail));
        $candidate = User::whereRaw('LOWER(email) = ?', [$email])->first();

        if (!$candidate) {
            $this->flashError = 'Пользователь с такой почтой не зарегистрирован';
            return;
        }

        if ($candidate->id === auth()->id()) {
            $this->flashError = 'Нельзя назначить себя официантом';
            return;
        }

        if ($candidate->isAdmin() || $candidate->isOwner()) {
            $this->flashError = 'Нельзя назначить официантом этого пользователя';
            return;
        }

        $already = DB::table('waiter_halls')
            ->where('user_id', $candidate->id)
            ->where('restaurant_id', $this->restaurant->id)
            ->where('hall', $this->waiterHall)
            ->exists();

        if ($already) {
            $this->flashError = 'Этот пользователь уже работает в этом зале';
            return;
        }

        DB::transaction(function () use ($candidate) {
            if ($candidate->role === 'client') {
                $candidate->update(['role' => 'waiter']);
            }

            DB::table('waiter_halls')->insert([
                'user_id'       => $candidate->id,
                'restaurant_id' => $this->restaurant->id,
                'hall'          => $this->waiterHall,
                'created_at'    => now(),
                'updated_at'    => now(),
            ]);
        });

        $this->flashMessage = 'Официант назначен в зал «' . $this->waiterHall . '»';
        $this->waiterEmail = '';
        $this->waiterHall = '';
    }

    public function removeWaiter(int $userId, string $hall): void
    {
        $this->ensureCanManage();
        $this->flashMessage = null;
        $this->flashError = null;

        DB::table('waiter_halls')
            ->where('user_id', $userId)
            ->where('restaurant_id', $this->restaurant->id)
            ->where('hall', $hall)
            ->delete();

        $remaining = DB::table('waiter_halls')->where('user_id', $userId)->count();
        if ($remaining === 0) {
            User::where('id', $userId)->where('role', 'waiter')
                ->update(['role' => 'client']);
        }

        $this->flashMessage = 'Официант снят с зала';
    }

    public function remove(int $userId): void
    {
        $this->ensureCanManage();
        $this->flashMessage = null;
        $this->flashError = null;

        DB::table('restaurant_user')
            ->where('restaurant_id', $this->restaurant->id)
            ->where('user_id', $userId)
            ->where('role', 'manager')
            ->delete();

        $remaining = DB::table('restaurant_user')
            ->where('user_id', $userId)
            ->where('role', 'manager')
            ->count();

        if ($remaining === 0) {
            User::where('id', $userId)
                ->where('role', 'manager')
                ->update(['role' => 'client']);
        }

        $this->flashMessage = 'Менеджер снят с ресторана';
    }

    public function render()
    {
        $managerIds = DB::table('restaurant_user')
            ->where('restaurant_id', $this->restaurant->id)
            ->where('role', 'manager')
            ->pluck('user_id');

        $managers = User::whereIn('id', $managerIds)
            ->orderBy('last_name')->orderBy('first_name')->get();

        $waiterRows = DB::table('waiter_halls')
            ->where('restaurant_id', $this->restaurant->id)
            ->orderBy('hall')
            ->get();

        $waiterIds = $waiterRows->pluck('user_id')->unique();
        $waiterUsers = User::whereIn('id', $waiterIds)->orderBy('last_name')->get()->keyBy('id');

        $waiters = $waiterRows->map(fn($row) => [
            'user' => $waiterUsers[$row->user_id] ?? null,
            'hall' => $row->hall,
        ])->filter(fn($x) => $x['user'] !== null);

        return view('livewire.restaurants.manage-managers', [
            'managers'     => $managers,
            'waiters'      => $waiters,
            'halls'        => $this->restaurant->halls(),
        ]);
    }
}
