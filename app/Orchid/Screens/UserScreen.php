<?php

namespace App\Orchid\Screens;

use App\Models\User;
use Orchid\Screen\Screen;
use Orchid\Screen\TD;
use Orchid\Screen\Actions\Link;
use Orchid\Support\Facades\Layout;

class UserScreen extends Screen
{
    /**
     * Fetch data to be displayed on the screen.
     *
     * @return array
     */
    public function query(): iterable
    {
        return ['users' => User::paginate()];
    }

    /**
     * The name of the screen displayed in the header.
     *
     * @return string|null
     */
    public function name(): ?string
    {
        return 'Список пользователей';
    }

    /**
     * The screen's action buttons.
     *
     * @return \Orchid\Screen\Action[]
     */
    public function commandBar(): iterable
    {
        return [
            Link::make('Добавить пользователя')
            ->icon('plus')
            ->route('platform.user.edit')
        ];
    }

    /**
     * The screen's layout elements.
     *
     * @return \Orchid\Screen\Layout[]|string[]
     */
    public function layout(): iterable
    {
        return [
            Layout::table('users', [
                TD::make('id', 'ID')->sort(),
                TD::make('name', 'Имя')->sort()->filter(TD::FILTER_TEXT),
                TD::make('email', 'Почта'),
                TD::make('password', 'Пароль'),
                TD::make('created_at', 'Создан')->render(function($user){
                    return $user->created_at->toDateTimeString();
                })->sort(),
                TD::make('Права доступа')->render(function($user){
                    return Link::make('platform.user.edit', $user);
                }),
            ])
        ];
    }
}
