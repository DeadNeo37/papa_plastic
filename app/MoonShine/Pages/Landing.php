<?php

declare(strict_types=1);

namespace App\MoonShine\Pages;

use App\Repository\Settings;
use MoonShine\Laravel\Pages\Page;
use MoonShine\Contracts\UI\ComponentContract;
use MoonShine\UI\Components\Alert;
use MoonShine\UI\Components\FormBuilder;
use MoonShine\UI\Components\Heading;
use MoonShine\UI\Components\Layout\Box;
use MoonShine\UI\Components\Layout\Column;
use MoonShine\UI\Components\Layout\Grid;
use MoonShine\UI\Fields\Date;
use MoonShine\UI\Fields\Email;
use MoonShine\UI\Fields\Image;
use MoonShine\UI\Fields\Select;
use MoonShine\UI\Fields\Text;
use MoonShine\UI\Fields\Textarea;


class Landing extends Page
{
    protected string $title = 'CustomPage';
    protected string $subtitle = 'Subtitle';

    /**
     * @return array<string, string>
     */
    public function getBreadcrumbs(): array
    {
        return [
            '#' => $this->getTitle()
        ];
    }

    public function getTitle(): string
    {
        return $this->title ?: 'Landing';
    }

    private function getHeaderBlock(Settings $settings): array
    {
        $settings->defineRegion("header");

        return [
            Heading::make('Шапка', 2),
            FormBuilder::make(route('saveHeaderBlock'))
                ->fields([
                    Image::make('Логотип', 'logo')
                        ->disk('images')
                        ->setValue($settings->getStringValue("logoImage"))
                        ->allowedExtensions(['jpg', 'jpeg', 'png', 'gif', 'svg', 'webp'])
                        ->removable()
                        ->required(),
//                    Image::make('Логотип', 'logo')
//                        ->multiple()
//                        ->disk('images')
//                        ->allowedExtensions(['jpg', 'jpeg', 'png', 'gif', 'webp'])
//                        ->removable()
//                        ->required(),
                ])
                ->submit(
                    label: 'Сохранить данные',
                    attributes: ['class' => 'btn-primary']
                )
        ];
    }

    private function getBannerBlock(Settings $settings): array
    {
        $settings->defineRegion("banner");

        return [
            Heading::make('Главный баннер', 2),
            FormBuilder::make(route('saveBannerBlock'))
                ->fields([
                    Text::make('Первая строка', 'firstLine')
                        ->setValue($settings->getStringValue("firstLine"))
                        ->placeholder('Введите текст первой строки'),
                    Text::make('Вторая строка', 'secondLine')
                        ->setValue($settings->getStringValue("secondLine"))
                        ->placeholder('Введите текст второй строки'),
                    Text::make('Третья строка', 'thirdLine')
                        ->setValue($settings->getStringValue("thirdLine"))
                        ->placeholder('Введите текст третьей строки'),
                    Image::make('Картинка баннера', 'bannerImage')
                        ->setValue($settings->getStringValue("bannerImage"))
                        ->disk('images')
                        ->allowedExtensions(['jpg', 'jpeg', 'png', 'gif', 'svg', 'webp'])
                        ->removable()
                        ->required(),
                ])
                ->submit(label: 'Сохранить данные', attributes: ['class' => 'btn-primary'])
        ];
    }

    private function getAboutUsBlock(Settings $settings): array
    {
        $settings->defineRegion("aboutUs");

        return [
            Heading::make('О нас', 2),
            FormBuilder::make(route('saveAboutUsBlock'))
                ->fields([
                    Text::make('Левый заголовок', 'leftTitle')
                        ->setValue($settings->getStringValue("leftTitle"))
                        ->placeholder('Введите текст'),

                    Textarea::make('Текст слева', 'leftTextArea')
                        ->setValue($settings->getStringValue("leftTextArea"))
                        ->placeholder('Введите текст'),

                    Text::make('Первый пункт слева', 'firstLeftItem')
                        ->setValue($settings->getStringValue("firstLeftItem"))
                        ->placeholder('Введите текст'),

                    Text::make('Второй пункт слева', 'secondLeftItem')
                        ->setValue($settings->getStringValue("secondLeftItem"))
                        ->placeholder('Введите текст'),

                    Image::make('Изображение слева', 'leftImage')
                        ->setValue($settings->getStringValue("leftImage"))
                        ->disk('images')
                        ->allowedExtensions(['jpg', 'jpeg', 'png', 'gif', 'svg', 'webp'])
                        ->removable()
                        ->required(),

                    Text::make('Правый заголовок', 'rightTitle')
                        ->setValue($settings->getStringValue("rightTitle"))
                        ->placeholder('Введите текст'),

                    Textarea::make('Текст справа', 'rightTextArea')
                        ->setValue($settings->getStringValue("rightTextArea"))
                        ->placeholder('Введите текст'),

                    Text::make('Первый пункт справа', 'firstRightItem')
                        ->setValue($settings->getStringValue("firstRightItem"))
                        ->placeholder('Введите текст'),

                    Text::make('Второй пункт справа', 'secondRightItem')
                        ->setValue($settings->getStringValue("secondRightItem"))
                        ->placeholder('Введите текст'),

                    Image::make('Изображение справа', 'rightImage')
                        ->setValue($settings->getStringValue("rightImage"))
                        ->disk('images')
                        ->allowedExtensions(['jpg', 'jpeg', 'png', 'gif', 'svg', 'webp'])
                        ->removable()
                        ->required(),

                ])
                ->submit(label: 'Сохранить данные', attributes: ['class' => 'btn-primary'])
        ];
    }

    private function getCommandBlock(Settings $settings): array
    {
        $settings->defineRegion("command");

        return [
            Heading::make('Команда', 2),
            FormBuilder::make(route('saveCommandBlock'))
                ->fields([
                    Textarea::make('Описание', 'description')
                        ->setValue($settings->getStringValue("description"))
                        ->placeholder('Введите текст'),

                    Image::make('Сотрудник 1', 'photo_1')
                        ->disk('images')
                        ->allowedExtensions(['jpg', 'jpeg', 'png', 'gif', 'svg', 'webp'])
                        ->removable()
                        ->setValue($settings->getStringValue("photo_1")),

                    Text::make('Имя сотрудника 1', 'name_1')
                        ->setValue($settings->getStringValue("name_1"))
                        ->placeholder('Введите текст'),

                    Text::make('Описание/должность сотрудника 1', 'position_1')
                        ->setValue($settings->getStringValue("position_1"))
                        ->placeholder('Введите текст'),

                    Image::make('Сотрудник 2', 'photo_2')
                        ->disk('images')
                        ->allowedExtensions(['jpg', 'jpeg', 'png', 'gif', 'svg', 'webp'])
                        ->setValue($settings->getStringValue("photo_2"))
                        ->removable(),

                    Text::make('Имя сотрудника 2', 'name_2')
                        ->setValue($settings->getStringValue("name_2"))
                        ->placeholder('Введите текст'),

                    Text::make('Описание/должность сотрудника 2', 'position_2')
                        ->setValue($settings->getStringValue("position_2"))
                        ->placeholder('Введите текст'),

                    Image::make('Сотрудник 3', 'photo_3')
                        ->disk('images')
                        ->allowedExtensions(['jpg', 'jpeg', 'png', 'gif', 'svg', 'webp'])
                        ->setValue($settings->getStringValue("photo_3"))
                        ->removable(),

                    Text::make('Имя сотрудника 3', 'name_3')
                        ->setValue($settings->getStringValue("name_3"))
                        ->placeholder('Введите текст'),

                    Text::make('Описание/должность сотрудника 3', 'position_3')
                        ->setValue($settings->getStringValue("position_3"))
                        ->placeholder('Введите текст'),

                    Image::make('Сотрудник 4', 'photo_4')
                        ->disk('images')
                        ->allowedExtensions(['jpg', 'jpeg', 'png', 'gif', 'svg', 'webp'])
                        ->setValue($settings->getStringValue("photo_4"))
                        ->removable(),

                    Text::make('Имя сотрудника 4', 'name_4')
                        ->setValue($settings->getStringValue("name_4"))
                        ->placeholder('Введите текст'),

                    Text::make('Описание/должность сотрудника 4', 'position_4')
                        ->setValue($settings->getStringValue("position_4"))
                        ->placeholder('Введите текст'),

                ])
                ->submit(label: 'Сохранить данные', attributes: ['class' => 'btn-primary'])
        ];
    }

    private function getServiceBlock(Settings $settings): array
    {
        $settings->defineRegion("services");

        return [
            Heading::make('Услуги', 2),
            FormBuilder::make(route('saveServiceBlock'))
                ->fields([
                    Text::make('Заголовок 1', 'title_1')
                        ->setValue($settings->getStringValue("title_1"))
                        ->placeholder('Введите текст'),
                    Text::make('Заголовок 2', 'title_2')
                        ->setValue($settings->getStringValue("title_2"))
                        ->placeholder('Введите текст'),
                    Text::make('Заголовок 3', 'title_3')
                        ->setValue($settings->getStringValue("title_3"))
                        ->placeholder('Введите текст'),
                    Text::make('Заголовок 4', 'title_4')
                        ->setValue($settings->getStringValue("title_4"))
                        ->placeholder('Введите текст'),


                ])
                ->submit(label: 'Сохранить данные', attributes: ['class' => 'btn-primary'])
        ];
    }

    private function getNewsBlock(Settings $settings): array
    {
        $settings->defineRegion("news");

        return [
            Heading::make('Новости', 2),
            FormBuilder::make(route('saveNewsBlock'))
                ->fields([
                    Text::make('Левый заголовок', 'leftMainTitle')
                        ->setValue($settings->getStringValue("leftMainTitle"))
                        ->placeholder('Введите текст'),

                    Text::make('Заголовок первой новости', 'leftNews_1')
                        ->setValue($settings->getStringValue("leftNews_1"))
                        ->placeholder('Введите текст'),
                    Textarea::make('Текст первой новости', 'leftDescription_1')
                        ->setValue($settings->getStringValue("leftDescription_1"))
                        ->placeholder('Введите текст'),

                    Text::make('Заголовок второй новости', 'leftNews_2')
                        ->setValue($settings->getStringValue("leftNews_2"))
                        ->placeholder('Введите текст'),
                    Textarea::make('Текст второй новости', 'leftDescription_2')
                        ->setValue($settings->getStringValue("leftDescription_2"))
                        ->placeholder('Введите текст'),
                    Image::make('Картинка второй новости', 'leftNewsImage_2')
                        ->disk('images')
                        ->allowedExtensions(['jpg', 'jpeg', 'png', 'gif', 'svg', 'webp'])
                        ->removable()
                        ->setValue($settings->getStringValue("leftNewsImage_2")),


                    Text::make('Заголовок третьей новости', 'leftNews_3')
                        ->setValue($settings->getStringValue("leftNews_3"))
                        ->placeholder('Введите текст'),
                    Textarea::make('Текст третьей новости', 'leftDescription_3')
                        ->setValue($settings->getStringValue("leftDescription_3"))
                        ->placeholder('Введите текст'),



                    Text::make('Правый заголовок', 'rightMainTitle')
                        ->setValue($settings->getStringValue("rightMainTitle"))
                        ->placeholder('Введите текст'),

                    Text::make('Заголовок первого баннера', 'rightBannerTitle_1')
                        ->setValue($settings->getStringValue("rightBannerTitle_1"))
                        ->placeholder('Введите текст'),
                    Text::make('Описание под заголовком первого баннера', 'rightSubTitleBanner_1')
                        ->setValue($settings->getStringValue("rightSubTitleBanner_1"))
                        ->placeholder('Введите текст'),
                    Image::make('Картинка первого баннера', 'rightImageBanner_1')
                        ->disk('images')
                        ->allowedExtensions(['jpg', 'jpeg', 'png', 'gif', 'svg', 'webp'])
                        ->removable()
                        ->setValue($settings->getStringValue("rightImageBanner_1")),



                    Text::make('Заголовок второго баннера', 'rightBannerTitle_2')
                        ->setValue($settings->getStringValue("rightBannerTitle_2"))
                        ->placeholder('Введите текст'),
                    Text::make('Описание под заголовком второго баннера', 'rightSubTitleBanner_2')
                        ->setValue($settings->getStringValue("rightSubTitleBanner_2"))
                        ->placeholder('Введите текст'),
                    Image::make('Картинка второго баннера', 'rightImageBanner_2')
                        ->disk('images')
                        ->allowedExtensions(['jpg', 'jpeg', 'png', 'gif', 'svg', 'webp'])
                        ->removable()
                        ->setValue($settings->getStringValue("rightImageBanner_2")),


                ])
                ->submit(label: 'Сохранить данные', attributes: ['class' => 'btn-primary'])
        ];
    }

    private function getGalleryBlock(Settings $settings): array
    {
        return [
            Heading::make('Галерея', 2),
            FormBuilder::make(route('saveGalleryBlock'))
                ->fields([
                    Text::make('Название', 'title')
                        ->required()
                        ->placeholder('Введите название'),

                ])
                ->submit(label: 'Сохранить данные', attributes: ['class' => 'btn-primary'])
        ];
    }

    private function getClientsBlock(Settings $settings): array
    {
        return [
            Heading::make('Клиенты', 2),
            FormBuilder::make(route('saveClientsBlock'))
                ->fields([
                    Text::make('Название', 'title')
                        ->required()
                        ->placeholder('Введите название'),

                ])
                ->submit(label: 'Сохранить данные', attributes: ['class' => 'btn-primary'])
        ];
    }

    private function getFooterBlock(Settings $settings): array
    {
        return [
            Heading::make('Подвал', 2),
            FormBuilder::make(route('saveFooterBlock'))
                ->fields([
                    Text::make('Название', 'title')
                        ->required()
                        ->placeholder('Введите название'),

                ])
                ->submit(label: 'Сохранить данные', attributes: ['class' => 'btn-primary'])
        ];
    }


    /**
     * @return list<ComponentContract>
     */
    protected function components(): iterable
    {
        $settingsRepository = new Settings();

        return [
            Grid::make([
                Column::make([
                    Box::make($this->getHeaderBlock($settingsRepository))
                ])->columnSpan(6),
                Column::make([
                    Box::make($this->getBannerBlock($settingsRepository))
                ])->columnSpan(6),
                Column::make([
                    Box::make($this->getAboutUsBlock($settingsRepository))
                ])->columnSpan(6),
                Column::make([
                    Box::make($this->getCommandBlock($settingsRepository))
                ])->columnSpan(6),
                Column::make([
                    Box::make($this->getServiceBlock($settingsRepository))
                ])->columnSpan(6),
                Column::make([
                    Box::make($this->getNewsBlock($settingsRepository))
                ])->columnSpan(6),
                Column::make([
                    Box::make($this->getGalleryBlock($settingsRepository))
                ])->columnSpan(6),
                Column::make([
                    Box::make($this->getClientsBlock($settingsRepository))
                ])->columnSpan(6),
                Column::make([
                    Box::make($this->getFooterBlock($settingsRepository))
                ])->columnSpan(6),
            ])

        ];
    }
}
