<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;

class UserController extends Controller
{
    /**
     * Display a listing of the resource.
     */
   public function index()
    {
        // Отримуємо всіх користувачів з бази даних з пагінацією (по 10 на сторінку)
        $users = User::paginate(10); 
    
        // Передаємо цих користувачів у шаблон, який створимо
        return view('users.index', compact('users'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        // Показуємо форму для створення користувача
        return view('users.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        // 1. Валідація даних (перевіряємо, чи все правильно ввели)
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users',
            'password' => 'required|string|min:8',
        ]);

        // 2. Створення користувача в базі даних
        // Пароль ОБОВ'ЯЗКОВО треба хешувати функцією bcrypt() або Hash::make()
        $user = new User();
        $user->name = $validated['name'];
        $user->email = $validated['email'];
        $user->password = bcrypt($validated['password']); 
        $user->save();

        // 3. Повертаємося на сторінку зі списком
        return redirect()->route('users.index');
    }

    /**
     * Display the specified resource.
     */
    public function show(User $user)
    {
        // Показуємо сторінку з деталями одного користувача
        return view('users.show', compact('user'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(User $user)
    {
        // Показуємо форму редагування (вона схожа на create, але з даними)
        return view('users.edit', compact('user'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, User $user)
    {
        // 1. Валідація. Зверніть увагу: ми дозволяємо залишити старий email 
        // і робимо пароль необов'язковим (nullable) при редагуванні.
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users,email,' . $user->id,
            'password' => 'nullable|string|min:8',
        ]);

        // 2. Оновлюємо дані
        $user->name = $validated['name'];
        $user->email = $validated['email'];
        
        // Якщо користувач ввів новий пароль - оновлюємо його
        if ($request->filled('password')) {
            $user->password = bcrypt($validated['password']);
        }
        
        $user->save();

        return redirect()->route('users.index');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(User $user)
    {
        // Видаляємо користувача з бази
        $user->delete();
        
        return redirect()->route('users.index');
    }
}
