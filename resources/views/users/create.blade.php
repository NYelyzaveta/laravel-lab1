<!DOCTYPE html>
<html lang="uk">
<head>
    <meta charset="UTF-8">
    <title>Додати користувача</title>
    <style>
        body { font-family: sans-serif; padding: 20px; }
        .form-group { margin-bottom: 15px; }
        label { display: block; margin-bottom: 5px; }
        input { padding: 8px; width: 300px; }
    </style>
</head>
<body>

    <h1>Створення нового користувача</h1>

    <form action="{{ route('users.store') }}" method="POST">
        @csrf <div class="form-group">
            <label>Ім'я:</label>
            <input type="text" name="name" required>
        </div>
        
        <div class="form-group">
            <label>Email:</label>
            <input type="email" name="email" required>
        </div>
        
        <div class="form-group">
            <label>Пароль:</label>
            <input type="password" name="password" required minlength="8">
        </div>
        
        <button type="submit" style="padding: 10px 20px;">Зберегти</button>
    </form>

    <br>
    <a href="{{ route('users.index') }}">Повернутися до списку</a>

</body>
</html>