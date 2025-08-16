<?php

declare(strict_types=1);

namespace App\MoonShine\Resources;

use Illuminate\Database\Eloquent\Model;
use App\Models\Review;
use App\MoonShine\Pages\Review\ReviewIndexPage;
use App\MoonShine\Pages\Review\ReviewFormPage;
use App\MoonShine\Pages\Review\ReviewDetailPage;

use MoonShine\Laravel\Resources\ModelResource;
use MoonShine\Laravel\Pages\Page;
use MoonShine\UI\Components\Layout\Box;
use MoonShine\UI\Fields\ID;
use MoonShine\UI\Fields\Image;
use MoonShine\UI\Fields\Number;
use MoonShine\UI\Fields\Text;
use MoonShine\UI\Fields\Textarea;

/**
 * @extends ModelResource<Review, ReviewIndexPage, ReviewFormPage, ReviewDetailPage>
 */
class ReviewResource extends ModelResource
{
    protected string $model = Review::class;

    protected string $title = 'Reviews';

    /**
     * @return list<Page>
     */
    /*protected function pages(): array
    {
        return [
            ReviewIndexPage::class,
            ReviewFormPage::class,
            ReviewDetailPage::class,
        ];
    }*/

    protected function indexFields(): iterable
    {
        return [
            ID::make(),
            Textarea::make("Текст сообщения", "text"),
            Text::make("Имя автора", "name"),
            Text::make("Должность", "position"),
            Image::make('Фото автора', "image"),
            Number::make("Сортировка", "sort")
        ];
    }

    protected function formFields(): iterable
    {
        return [
            Box::make([
                ID::make(),
                Textarea::make("Текст сообщения", "text"),
                Text::make("Имя автора", "name"),
                Text::make("Должность", "position"),
                Image::make('Фото автора', "image"),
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
     * @param Review $item
     *
     * @return array<string, string[]|string>
     * @see https://laravel.com/docs/validation#available-validation-rules
     */
    protected function rules(mixed $item): array
    {
        return [];
    }
}
