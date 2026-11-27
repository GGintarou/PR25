@extends('layouts.app')

@section('title', 'Обращение #' . $ticket['id'])

@section('content')
    <h1>Обращение #{{ $ticket['id'] }}</h1>

    <div class="card">
        <p><strong>Тема:</strong> {{ $ticket['subject'] }}</p>
        <p><strong>Приоритет:</strong> {{ $ticket['priority'] }}</p>
        <p><strong>Сообщение:</strong> {{ $ticket['message'] }}</p>
    </div>

    <form method="POST" action="{{ route('tickets.destroy', ['id' => $ticket['id']]) }}" style="margin-bottom: 12px;">
        @csrf
        @method('DELETE')
        <button type="submit">Удалить обращение</button>
    </form>

    <p><a href="{{ route('tickets.index') }}">Назад к списку</a></p>
@endsection

Шаг 6. Открой resources/views/about.blade.php и вставь код страницы о сервисе (доп. задание 2):

@extends('layouts.app')

@section('title', 'О сервисе')

@section('content')
    <h1>О сервисе «Служба заявок»</h1>
    <p>Данное веб-приложение предназначено для регистрации обращений пользователей, просмотра подробной информации по каждой заявке, фильтрации по уровню приоритета и отдачи списка обращений в формате JSON.</p>
    <p><a href="{{ route('tickets.index') }}">Перейти к списку обращений</a></p>
@endsection
