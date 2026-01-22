<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Поиск маршрутов</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
</head>
<body class="container mt-5">
    <h2>Поиск городских маршрутов</h2>

    <form action="{{ route('search.routes') }}" method="GET" class="mb-4">
        <div class="input-group">
            <input type="text" name="end_point" class="form-control" placeholder="Введите конечный пункт..." value="{{ $endpoint }}">
            <button class="btn btn-primary" type="submit">Найти</button>
        </div>
    </form>

    @if($endpoint)
        <h4>Найдено маршрутов: {{ $count }}</h4>
        <table class="table table-striped mt-3">
            <thead>
                <tr>
                    <th>№ Маршрута</th>
                    <th>Начальный пункт</th>
                    <th>Конечный пункт</th>
                    <th>Мин. интервал (пик)</th>
                </tr>
            </thead>
            <tbody>
                @foreach($routes as $route)
                <tr>
                    <td>{{ $route->number }}</td>
                    <td>{{ $route->start_point }}</td>
                    <td>{{ $route->end_point }}</td>
                    <td>
                        {{-- Берем минимальный интервал среди всех остановок маршрута --}}
                        {{ $route->stops->min('pivot.interval_peak') }} мин.
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    @endif
</body>
</html>