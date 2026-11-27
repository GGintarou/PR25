@extends('layouts.app')

@section('title', 'Список обращений')

@section('content')
    <h1>Служба заявок</h1>

    <form method="GET" action="{{ route('tickets.index') }}" style="margin-bottom: 16px;">
        <label for="priority">Приоритет:</label>
        <select name="priority" id="priority">
            <option value="">Все приоритеты</option>
            <option value="low" @selected($selectedPriority === 'low')>Низкий (low)</option>
            <option value="normal" @selected($selectedPriority === 'normal')>Обычный (normal)</option>
            <option value="high" @selected($selectedPriority === 'high')>Высокий (high)</option>
        </select>
        <button type="submit">Показать</button>
    </form>

    <p>Найдено обращений: {{ count($tickets) }}</p>

    @forelse ($tickets as $ticket)
        <div class="card">
            <h3>#{{ $ticket['id'] }} {{ $ticket['subject'] }}</h3>
            <p>Приоритет: {{ $ticket['priority'] }}</p>
            <p>
                <a href="{{ route('tickets.show', ['id' => $ticket['id']]) }}">Подробнее</a>
            </p>
        </div>
    @empty
        @if ($selectedPriority !== '')
            <p>Обращений с выбранным приоритетом не найдено.</p>
            <p><a href="{{ route('tickets.index') }}">Сбросить фильтр</a></p>
        @else
            <p>Обращений пока нет</p>
        @endif
    @endforelse
@endsection
