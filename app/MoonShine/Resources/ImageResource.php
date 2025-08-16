<?php

declare(strict_types=1);

namespace App\MoonShine\Resources;

use Illuminate\Database\Eloquent\Model;
use App\Models\Image;
use App\MoonShine\Pages\Image\ImageIndexPage;
use App\MoonShine\Pages\Image\ImageFormPage;
use App\MoonShine\Pages\Image\ImageDetailPage;

use MoonShine\Laravel\Resources\ModelResource;
use MoonShine\Laravel\Pages\Page;
use MoonShine\UI\Components\Layout\Box;
use MoonShine\UI\Fields\ID;
use MoonShine\UI\Fields\Image as ImageComponentMoonshine;
use MoonShine\UI\Fields\Number;
use MoonShine\UI\Fields\Select;
use MoonShine\UI\Fields\Text;
use MoonShine\UI\Fields\Textarea;

/**
 * @extends ModelResource<Image, ImageIndexPage, ImageFormPage, ImageDetailPage>
 */
class ImageResource extends ModelResource
{
    protected string $model = Image::class;

    protected string $title = 'Images';

    /**
     * @return list<Page>
     */
   /* protected function pages(): array
    {
        return [
            ImageIndexPage::class,
            ImageFormPage::class,
            ImageDetailPage::class,
        ];
    }*/


    protected function indexFields(): iterable
    {
        return [
            ID::make(),
            Text::make("Основной заголовок", "title"),
            Text::make("Описание", "description"),
            ImageComponentMoonshine::make('Фото', "image"),
            Select::make('Колонка', 'column')
                ->options([
                    '1' => 'Первая колонка',
                    '2' => 'Вторая колонка',
                    '3' => 'Третья колонка',
                    '4' => 'Четвертая колонка',
                ]),
            Number::make("Сортировка", "sort")
        ];
    }

    protected function formFields(): iterable
    {
        return [
            Box::make([
                ID::make(),
                Text::make("Основной заголовок", "title"),
                Text::make("Описание", "description"),
                ImageComponentMoonshine::make('Фото', "image"),
                Select::make('Колонка', 'column')
                    ->options([
                        '1' => 'Первая колонка',
                        '2' => 'Вторая колонка',
                        '3' => 'Третья колонка',
                        '4' => 'Четвертая колонка',
                    ]),
                Number::make("Сортировка", "sort")
            ]),
        ];
    }

    protected function detailFields(): iterable
    {
        return [
            Text::make('Title', 'title'),
            Text::make('Subtitle'),
        ];
    }

    /**
     * @param Image $item
     *
     * @return array<string, string[]|string>
     * @see https://laravel.com/docs/validation#available-validation-rules
     */
    protected function rules(mixed $item): array
    {
        return [];
    }
}
