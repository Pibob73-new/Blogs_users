<?php

namespace App\Orchid\Screens\Blog;

use App\Models\Blog;
use Orchid\Screen\Screen;
use Orchid\Screen\TD;
use Orchid\Screen\Actions\Link;
use Orchid\Support\Facades\Layout;
use Orchid\Screen\Actions\Button;

class BlogScreen extends Screen
{
     /**
     * Fetch data to be displayed on the screen.
     *
     * @return array
     */
    public function query(): iterable
    {
        return ['blogs' => Blog::paginate()];
    }

    /**
     * The name of the screen displayed in the header.
     *
     * @return string|null
     */
    public function name(): ?string
    {
        return 'Список статей';
    }

    /**
     * The screen's action buttons.
     *
     * @return \Orchid\Screen\Action[]
     */
    public function commandBar(): iterable
    {
        return [
            Link::make('Добавить статью')
            ->icon('plus')
            ->route('platform.blog.edit')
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
            Layout::table('blogs', [
                TD::make('id', 'ID')->sort(),
                TD::make('name', 'Создатель')->render(function($blog){
                    return $blog->user->name;
                })->sort()->filter(TD::FILTER_TEXT),
                TD::make('title', 'Название')->sort()->filter(TD::FILTER_TEXT),
                TD::make('text', 'Текст'),
                TD::make('created_at', 'Создан')->render(function($blog){
                    return $blog->created_at->toDateTimeString();
                })->sort(),
                TD::make('Действия')->render(function($blog){
                    return Link::make('Редактировать')->route('platform.blog.edit', $blog);
                })
            ])
        ];
    }
}
