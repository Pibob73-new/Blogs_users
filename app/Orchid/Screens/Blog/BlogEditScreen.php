<?php

namespace App\Orchid\Screens\Blog;

use App\Models\Blog;
use App\Models\User;
use Illuminate\Http\Request;
use Orchid\Screen\Fields\Input;
use Orchid\Screen\Fields\Quill;
use Orchid\Screen\Fields\Select;
use Orchid\Support\Facades\Layout;
use Orchid\Screen\Actions\Button;
use Orchid\Screen\Screen;
use Illuminate\Container\Attributes\Auth;

class BlogEditScreen extends Screen
{
    public $blog;
    /**
     * Fetch data to be displayed on the screen.
     *
     * @return array
     */
    public function query(Blog $blog): iterable
    {
        return ['blog' => $blog];
    }

    /**
     * The name of the screen displayed in the header.
     *
     * @return string|null
     */
    public function name(): ?string
    {
        return $this->blog->exists? 'Редактировать' : 'Создать';
    }

    /**
     * The screen's action buttons.
     *
     * @return \Orchid\Screen\Action[]
     */
    public function commandBar(): iterable
    {
        return [
            Button::make('Создать')->method('createOrUpdate')->canSee(!$this->blog->exists),
            Button::make('Изменить')->method('createOrUpdate')->canSee($this->blog->exists),
            Button::make('Удалить')->method('remove')->canSee($this->blog->exists),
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
            Layout::rows([
                Input::make('blog.title')
                    ->title('Заголовок')
                    ->placeholder('Введите заголовок')
                    ->required(),

                Quill::make('blog.text')
                    ->title('Текст статьи')
                    ->placeholder('Начните писать...'),
            ]),];
    }
    public function createOrUpdate(Request $request){
        $request->validate([
            'blog.title' => 'required|min:3|max:255',
        ]);
        $request->user()->blogs()->create($request->get("blog"));
        return redirect()->route('platform.blog.list');
    }
    public function remove(Blog $blog){
        $blog->delete();
        return redirect()->route('platform.blog.list');
    }
}
