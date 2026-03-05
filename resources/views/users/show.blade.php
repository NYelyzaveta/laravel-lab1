<!DOCTYPE html>
<html lang="uk">
<head>
    <meta charset="UTF-8">
    <title>Перегляд користувача</title>
</head>
<body style="font-family: sans-serif; padding: 20px;">

    <h1>Деталі користувача: {{ $user->name }}</h1>

    <ul>
        <li><strong>ID:</strong> {{ $user->id }}</li>
        <li><strong>Ім'я:</strong> {{ $user->name }}</li>
        <li><strong>Email:</strong> {{ $user->email }}</li>
        <li><strong>Дата створення:</strong> {{ $user->created_at }}</li>
    </ul>

    <a href="{{ route('users.index') }}">Повернутися до списку</a>

</body>
</html>