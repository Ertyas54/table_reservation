@php use Carbon\Carbon; @endphp

<div>
    <div class="page">
        <div class="page-header">
            <div>
                <p class="page-header__eyebrow">Моя смена</p>
                <h1 class="page-header__title">Заявки моих залов</h1>
                <p class="page-header__subtitle">
                    Закрывайте брони, когда гости обслужены
                </p>
            </div>
            <span class="toolbar__hint">
                Открытых: <b>{{ $openCount }}</b>
                · Закрытых: <b>{{ $totalCount - $openCount }}</b>
            </span>
        </div>

        @if (session('message'))
            <div class="flash flash--success">{{ session('message') }}</div>
        @endif
        @if (session('error'))
            <div class="flash flash--error">{{ session('error') }}</div>
        @endif

        @if ($groups->isEmpty())
            <div class="empty-state">
                <div class="empty-state__icon">
                    <svg aria-hidden="true" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M20 7h-9"/><path d="M14 17H5"/><circle cx="17" cy="17" r="3"/><circle cx="7" cy="7" r="3"/></svg>
                </div>
                <div class="empty-state__title">Активных заявок нет</div>
                <div class="empty-state__text">Все брони в ваших залах закрыты</div>
            </div>
        @else
            @foreach ($groups as $groupId => $items)
                @php
                    $first    = $items->first();
                    $date     = Carbon::parse($first->booking_date);
                    $bySlot   = $items->groupBy('slot_id');
                    $tables   = $items->pluck('table')->unique('id');
                    $isServed = $first->served_at !== null;
                @endphp
                <div class="request-card {{ $isServed ? 'request-card--served' : '' }}">
                    <div class="request-card__header">
                        <div class="date-block">
                            <span class="date-block__day">{{ $date->day }}</span>
                            <span class="date-block__month">{{ ['','янв','фев','мар','апр','мая','июн','июл','авг','сен','окт','ноя','дек'][$date->month] }}</span>
                        </div>
                        <div class="request-card__heading">
                            <h2 class="request-card__title">{{ $first->restaurant->name }}</h2>
                            <p class="request-card__subtitle">
                                {{ $date->format('d.m.Y') }} · {{ $first->user->first_name }} {{ $first->user->last_name }}
                            </p>
                        </div>
                        @if ($isServed)
                            <span class="badge badge--inactive">Закрыто</span>
                        @endif
                    </div>
                    <div class="request-card__body">
                        <div class="request-card__row">
                            <span class="request-card__label">Столики</span>
                            <span>
                                @foreach ($tables as $t)
                                    <span class="badge badge--zone">{{ $t->table_number }} · {{ $t->location }}</span>
                                @endforeach
                            </span>
                        </div>
                        <div class="request-card__row">
                            <span class="request-card__label">Время</span>
                            <span>
                                @foreach ($bySlot as $slotId => $slotItems)
                                    @php $slot = $slotItems->first()->slot; @endphp
                                    <span class="badge badge--zone">
                                        {{ Carbon::parse($slot->start_time)->format('H:i') }}–{{ Carbon::parse($slot->end_time)->format('H:i') }}
                                    </span>
                                @endforeach
                            </span>
                        </div>
                        @if ($first->comment)
                            <div class="request-card__row">
                                <span class="request-card__label">Комментарий</span>
                                <blockquote class="request-card__quote">{{ $first->comment }}</blockquote>
                            </div>
                        @endif
                    </div>
                    <div class="request-card__footer">
                        @if ($isServed)
                            <span class="request-card__footer-note">
                                Заявка автоматически удалится из списка после окончания слота
                            </span>
                        @else
                            <span class="request-card__footer-note">Гости обслужены — закройте заявку</span>
                            <button wire:click="markServed('{{ $groupId }}')"
                                    wire:confirm="Закрыть заявку?"
                                    class="btn btn--primary">
                                <svg aria-hidden="true" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M20 6 9 17l-5-5"/></svg>
                                Закрыть
                            </button>
                        @endif
                    </div>
                </div>
            @endforeach
        @endif
    </div>
</div>
