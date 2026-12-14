<div>
    <div class="page">
        <div class="page-header">
            <div>
                <p class="page-header__eyebrow">Управление</p>
                <h1 class="page-header__title">
                    Сотрудники ресторана «{{ $restaurant->name }}»
                </h1>
                <p class="page-header__subtitle">
                    Управляйте менеджерами и официантами заведения
                </p>
            </div>
            <div class="page-header__actions">
                <a href="{{ route('restaurants.index') }}" class="btn btn--ghost">
                    <svg aria-hidden="true" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M19 12H5"/><path d="m12 19-7-7 7-7"/></svg>
                    К ресторанам
                </a>
            </div>
        </div>

        @if ($flashMessage)
            <div class="flash flash--success">{{ $flashMessage }}</div>
        @endif
        @if ($flashError)
            <div class="flash flash--error">{{ $flashError }}</div>
        @endif

        <div class="staff-columns">
            {{-- ЛЕВАЯ КОЛОНКА: МЕНЕДЖЕРЫ --}}
            <div class="staff-column">
                <div class="form-card">
                    <div class="form-card__header">
                        <h2 class="form-card__title">Менеджеры</h2>
                        <p class="form-card__subtitle">Управляют столиками, слотами и заявками</p>
                    </div>
                    <div class="form-card__body">
                        <div class="form-field">
                            <label class="form-field__label">Email пользователя</label>
                            <input type="email"
                                   wire:model="email"
                                   wire:keydown.enter="addByEmail"
                                   placeholder="manager@example.com"
                                   class="form-field__input @error('email') form-field__input--error @enderror">
                            @error('email') <div class="form-field__error">{{ $message }}</div> @enderror
                        </div>
                        <div class="form-card__actions">
                            <button wire:click="addByEmail" wire:loading.attr="disabled" class="btn btn--primary">
                                <svg aria-hidden="true" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 5v14M5 12h14"/></svg>
                                Назначить менеджером
                            </button>
                        </div>
                    </div>
                </div>

                <div class="form-card" style="margin-top: 16px;">
                    <div class="form-card__header">
                        <h2 class="form-card__title">Текущие менеджеры</h2>
                        <p class="form-card__subtitle">Всего: {{ $managers->count() }}</p>
                    </div>
                    <div class="form-card__body">
                        @if ($managers->isEmpty())
                            <div class="empty-state" style="padding: 16px; text-align: center;">
                                <div class="empty-state__text">Менеджеров пока нет</div>
                            </div>
                        @else
                            <div class="managers-list">
                                @foreach ($managers as $manager)
                                    <div class="manager-row" wire:key="manager-{{ $manager->id }}">
                                        <div class="manager-row__info">
                                            <div class="manager-row__avatar">
                                                {{ mb_strtoupper(mb_substr($manager->first_name, 0, 1) . mb_substr($manager->last_name, 0, 1)) }}
                                            </div>
                                            <div>
                                                <div class="manager-row__name">{{ $manager->first_name }} {{ $manager->last_name }}</div>
                                                <div class="manager-row__email">{{ $manager->email }}</div>
                                            </div>
                                        </div>
                                        <button wire:click="remove({{ $manager->id }})"
                                                wire:confirm="Снять {{ $manager->first_name }} с должности менеджера?"
                                                class="btn btn--outline-danger">
                                            Снять
                                        </button>
                                    </div>
                                @endforeach
                            </div>
                        @endif
                    </div>
                </div>
            </div>

            {{-- ПРАВАЯ КОЛОНКА: ОФИЦИАНТЫ --}}
            <div class="staff-column">
                <div class="form-card">
                    <div class="form-card__header">
                        <h2 class="form-card__title">Официанты</h2>
                        <p class="form-card__subtitle">Закрывают брони в своём зале</p>
                    </div>
                    <div class="form-card__body">
                        @if(empty($halls))
                            <div class="form-field__hint">
                                Сначала создайте столики в ресторане — залы появятся автоматически
                            </div>
                        @else
                            <div class="form-row">
                                <div class="form-field">
                                    <label class="form-field__label">Email пользователя</label>
                                    <input type="email"
                                           wire:model="waiterEmail"
                                           placeholder="waiter@example.com"
                                           class="form-field__input @error('waiterEmail') form-field__input--error @enderror">
                                    @error('waiterEmail') <div class="form-field__error">{{ $message }}</div> @enderror
                                </div>
                                <div class="form-field">
                                    <label class="form-field__label">Зал</label>
                                    <select wire:model="waiterHall"
                                            class="form-field__select @error('waiterHall') form-field__select--error @enderror">
                                        <option value="">— выберите —</option>
                                        @foreach($halls as $hall)
                                            <option value="{{ $hall }}">{{ $hall }}</option>
                                        @endforeach
                                    </select>
                                    @error('waiterHall') <div class="form-field__error">{{ $message }}</div> @enderror
                                </div>
                            </div>
                            <div class="form-card__actions">
                                <button wire:click="addWaiter" wire:loading.attr="disabled" class="btn btn--primary">
                                    <svg aria-hidden="true" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 5v14M5 12h14"/></svg>
                                    Назначить официантом
                                </button>
                            </div>
                        @endif
                    </div>
                </div>

                <div class="form-card" style="margin-top: 16px;">
                    <div class="form-card__header">
                        <h2 class="form-card__title">Текущие официанты</h2>
                        <p class="form-card__subtitle">Всего: {{ $waiters->count() }}</p>
                    </div>
                    <div class="form-card__body">
                        @if ($waiters->isEmpty())
                            <div class="empty-state" style="padding: 16px; text-align: center;">
                                <div class="empty-state__text">Официантов пока нет</div>
                            </div>
                        @else
                            <div class="managers-list">
                                @foreach ($waiters as $row)
                                    @php $waiter = $row['user']; @endphp
                                    <div class="manager-row" wire:key="waiter-{{ $waiter->id }}-{{ md5($row['hall']) }}">
                                        <div class="manager-row__info">
                                            <div class="manager-row__avatar manager-row__avatar--waiter">
                                                {{ mb_strtoupper(mb_substr($waiter->first_name, 0, 1) . mb_substr($waiter->last_name, 0, 1)) }}
                                            </div>
                                            <div>
                                                <div class="manager-row__name">{{ $waiter->first_name }} {{ $waiter->last_name }}</div>
                                                <div class="manager-row__email">
                                                    {{ $waiter->email }} · <span class="badge badge--zone">{{ $row['hall'] }}</span>
                                                </div>
                                            </div>
                                        </div>
                                        <button wire:click="removeWaiter({{ $waiter->id }}, '{{ $row['hall'] }}')"
                                                wire:confirm="Снять {{ $waiter->first_name }} с зала «{{ $row['hall'] }}»?"
                                                class="btn btn--outline-danger">
                                            Снять
                                        </button>
                                    </div>
                                @endforeach
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
