<!DOCTYPE html>
<html lang="uk">
<head>
    <meta charset="UTF-8">
    <title>Редагувати користувача</title>
    <style>
        body { font-family: sans-serif; padding: 20px; }
        .form-group { margin-bottom: 15px; }
        label { display: block; margin-bottom: 5px; }
        input { padding: 8px; width: 300px; }
    </style>
</head>
<body>

    <h1>Редагування користувача</h1>

    <form action="{{ route('users.update', $user->id) }}" method="POST">
        @csrf
        @method('PUT') <div class="form-group">
            <label>Ім'я:</label>
            <input type="text" name="name" value="{{ $user->name }}" required>
        </div>
        
        <div class="form-group">
            <label>Email:</label>
            <input type="email" name="email" value="{{ $user->email }}" required>
        </div>
        
        <div class="form-group">
            <label>Новий пароль (залиште порожнім, якщо не хочете змінювати):</label>
            <input type="password" name="password" minlength="8">
        </div>
        
        <button type="submit" style="padding: 10px 20px;">Зберегти зміни</button>
    </form>

    <br>
    <a href="{{ route('users.index') }}">Повернутися до списку</a>

</body>
</html>