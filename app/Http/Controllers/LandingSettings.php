<?php

namespace App\Http\Controllers;

use App\DataAccess\Settings;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use MoonShine\Laravel\Http\Controllers\MoonShineController;
use MoonShine\Laravel\MoonShineRequest;
use MoonShine\Support\Enums\ToastType;

class LandingSettings extends MoonShineController
{
    /*protected function createThumbnail($file, string $fileName): void
    {
        try {
            if (class_exists('\Intervention\Image\Facades\Image')) {
                $image = InterventionImage::make($file);

                $image->fit(300, 300, function ($constraint) {
                    $constraint->upsize();
                });

                $thumbnailName = 'thumb_' . $fileName;
                $thumbnailPath = storage_path('app/public/logos/' . $thumbnailName);
                $image->save($thumbnailPath, 80); // 80% качество
            }
        } catch (\Exception $e) {
            \Log::warning('Thumbnail creation failed: ' . $e->getMessage());
        }
    }

    protected function saveLogo(string $path, ?string $title, array $metadata = []): void
    {
        DB::table('settings')->updateOrInsert(
            ['key' => 'company_logo'],
            [
                'value' => $path,
                'title' => $title,
                'metadata' => json_encode($metadata),
                'updated_at' => now()
            ]
        );
    }

    protected function removeOldLogo(): void
    {
        $oldRecord = DB::table('settings')
            ->where('key', 'company_logo')
            ->first();

        if ($oldRecord && $oldRecord->value) {
            $oldPath = str_replace('storage/', '', $oldRecord->value);

            // Удаляем основной файл
            if (Storage::disk('public')->exists($oldPath)) {
                Storage::disk('public')->delete($oldPath);
            }

            // Удаляем превью если есть
            $pathInfo = pathinfo($oldPath);
            $thumbnailPath = $pathInfo['dirname'] . '/thumb_' . $pathInfo['basename'];
            if (Storage::disk('public')->exists($thumbnailPath)) {
                Storage::disk('public')->delete($thumbnailPath);
            }
        }
    }

    private function saveManyImagesToStore(MoonShineRequest $request, string $codeField): string
    {
        if ($request->hasFile($codeField)) {
            $listFiles = $request->file($codeField);
            foreach ($listFiles as $file) {
                $result = $file->store("", 'images');
            }

        }

        return "";
    }*/

    /*protected function saveImageToStore(MoonShineRequest $request, string $codeField): string
    {
        if ($request->hasFile($codeField)) {
            $file = $request->file($codeField);
            return $file->store("", 'images');
        }

        return "";
    }*/

    private function saveAndRegistrationImageToDB(
        MoonShineRequest $request,
        Settings $settingsDA,
        string $codeField,
        string $codeRegion,
        string $codeDBField
    ) {
        if ($request->hasFile($codeField)) {
            $file = $request->file($codeField);
            $fileName = $file->store("", 'images');

            $settingsDA
                ->setRegion($codeRegion)
                ->setStringValue($codeDBField, $fileName);
        }
    }

    public function saveHeaderBlock(MoonShineRequest $request, Settings $settingsDA): RedirectResponse
    {
        if ($request->hasFile('logo')) {
            $file = $request->file('logo');
            $result = $file->store("", 'images');

            $settingsDA
                ->setRegion("header")
                ->setStringValue('logoImage', $result);

            $this->toast('Success', ToastType::SUCCESS);
        }

        return back();
    }

    public function saveBannerBlock(MoonShineRequest $request, Settings $settingsDA): RedirectResponse
    {
        $settingsDA->setRegion("banner");

        if ($request->hasFile('bannerImage')) {
            $file = $request->file('bannerImage');
            $image = $file->store("", 'images');

            $settingsDA
                ->setStringValue('bannerImage', $image);

            $this->toast('Success', ToastType::SUCCESS);
        }

        $settingsDA->setStringValue('firstLine', $request->has("firstLine") ? $request->post("firstLine") : "");
        $settingsDA->setStringValue('secondLine', $request->has("secondLine") ? $request->post("secondLine") : "");
        $settingsDA->setStringValue('thirdLine', $request->has("thirdLine") ? $request->post("thirdLine") : "");

        $this->toast("Success", ToastType::SUCCESS);

        return back();
    }

    public function saveAboutUsBlock(MoonShineRequest $request, Settings $settingsDA): RedirectResponse
    {
        $settingsDA->setRegion('aboutUs');
        $settingsDA->setStringValue('leftTitle', $request->has("leftTitle") ? $request->post("leftTitle") : "");
        $settingsDA->setStringValue('leftTextArea', $request->has("leftTextArea") ? $request->post("leftTextArea") : "");
        $settingsDA->setStringValue('firstLeftItem', $request->has("firstLeftItem") ? $request->post("firstLeftItem") : "");
        $settingsDA->setStringValue('secondLeftItem', $request->has("secondLeftItem") ? $request->post("secondLeftItem") : "");

        $this->saveAndRegistrationImageToDB($request, $settingsDA, 'leftImage', 'aboutUs', 'leftImage');

        $settingsDA->setStringValue('rightTitle', $request->has("rightTitle") ? $request->post("rightTitle") : "");
        $settingsDA->setStringValue('rightTextArea', $request->has("rightTextArea") ? $request->post("rightTextArea") : "");
        $settingsDA->setStringValue('firstRightItem', $request->has("firstRightItem") ? $request->post("firstRightItem") : "");
        $settingsDA->setStringValue('secondRightItem', $request->has("secondRightItem") ? $request->post("secondRightItem") : "");

        $this->saveAndRegistrationImageToDB($request, $settingsDA, 'rightImage', 'aboutUs', 'rightImage');

        $this->toast('Success', ToastType::SUCCESS);

        return back();
    }

    public function saveCommandBlock(MoonShineRequest $request, Settings $settingsDA): RedirectResponse
    {
        $settingsDA->setRegion("command");
        $settingsDA->setStringValue('description', $request->has("description") ? $request->post("description") : "");
        $settingsDA->setStringValue('name_1', $request->has("name_1") ? $request->post("name_1") : "");
        $settingsDA->setStringValue('position_1', $request->has("position_1") ? $request->post("position_1") : "");
        $settingsDA->setStringValue('name_2', $request->has("name_2") ? $request->post("name_2") : "");
        $settingsDA->setStringValue('position_2', $request->has("position_2") ? $request->post("position_2") : "");
        $settingsDA->setStringValue('name_3', $request->has("name_3") ? $request->post("name_3") : "");
        $settingsDA->setStringValue('position_3', $request->has("position_3") ? $request->post("position_3") : "");
        $settingsDA->setStringValue('name_4', $request->has("name_4") ? $request->post("name_4") : "");
        $settingsDA->setStringValue('position_4', $request->has("position_4") ? $request->post("position_4") : "");

        $this->saveAndRegistrationImageToDB($request, $settingsDA, 'photo_1', 'command', 'photo_1');
        $this->saveAndRegistrationImageToDB($request, $settingsDA, 'photo_2', 'command', 'photo_2');
        $this->saveAndRegistrationImageToDB($request, $settingsDA, 'photo_3', 'command', 'photo_3');
        $this->saveAndRegistrationImageToDB($request, $settingsDA, 'photo_4', 'command', 'photo_4');

        $this->toast("Success", ToastType::SUCCESS);

        return back();
    }

    public function saveServiceBlock(MoonShineRequest $request, Settings $settingsDA): RedirectResponse
    {
        $settingsDA->setRegion("services");

        $settingsDA->setStringValue('title_1', $request->has("title_1") ? $request->post("title_1") : "");
        $settingsDA->setStringValue('title_2', $request->has("title_2") ? $request->post("title_2") : "");
        $settingsDA->setStringValue('title_3', $request->has("title_3") ? $request->post("title_3") : "");
        $settingsDA->setStringValue('title_4', $request->has("title_4") ? $request->post("title_4") : "");

        $this->toast("Success", ToastType::SUCCESS);

        return back();
    }

    public function saveNewsBlock(MoonShineRequest $request, Settings $settingsDA)
    {
        $settingsDA->setRegion("news");

        $settingsDA->setStringValue('leftMainTitle', $request->has("leftMainTitle") ? $request->post("leftMainTitle") : "");

        $settingsDA->setStringValue('leftNews_1', $request->has("leftNews_1") ? $request->post("leftNews_1") : "");
        $settingsDA->setStringValue('leftDescription_1', $request->has("leftDescription_1") ? $request->post("leftDescription_1") : "");

        $settingsDA->setStringValue('leftNews_2', $request->has("leftNews_2") ? $request->post("leftNews_2") : "");
        $settingsDA->setStringValue('leftDescription_2', $request->has("leftDescription_2") ? $request->post("leftDescription_2") : "");
        $this->saveAndRegistrationImageToDB($request, $settingsDA, 'leftNewsImage_2', 'news', 'leftNewsImage_2');

        $settingsDA->setStringValue('leftNews_3', $request->has("leftNews_3") ? $request->post("leftNews_3") : "");
        $settingsDA->setStringValue('leftDescription_3', $request->has("leftDescription_3") ? $request->post("leftDescription_3") : "");


        $settingsDA->setStringValue('rightMainTitle', $request->has("rightMainTitle") ? $request->post("rightMainTitle") : "");

        $settingsDA->setStringValue('rightBannerTitle_1', $request->has("rightBannerTitle_1") ? $request->post("rightBannerTitle_1") : "");
        $settingsDA->setStringValue('rightSubTitleBanner_1', $request->has("rightSubTitleBanner_1") ? $request->post("rightSubTitleBanner_1") : "");
        $this->saveAndRegistrationImageToDB($request, $settingsDA, 'rightImageBanner_1', 'news', 'rightImageBanner_1');

        $settingsDA->setStringValue('rightBannerTitle_2', $request->has("rightBannerTitle_2") ? $request->post("rightBannerTitle_2") : "");
        $settingsDA->setStringValue('rightSubTitleBanner_2', $request->has("rightSubTitleBanner_2") ? $request->post("rightSubTitleBanner_2") : "");
        $this->saveAndRegistrationImageToDB($request, $settingsDA, 'rightImageBanner_2', 'news', 'rightImageBanner_2');


        $this->toast("Success", ToastType::SUCCESS);

        return back();
    }

    public function saveGalleryBlock(MoonShineRequest $request)
    {
        $this->toast('Hello world' . $request->get('logo'), ToastType::SUCCESS);

        return back();
    }

    public function saveClientsBlock(MoonShineRequest $request)
    {
        $this->toast('Hello world' . $request->get('logo'), ToastType::SUCCESS);

        return back();
    }

    public function saveFooterBlock(MoonShineRequest $request)
    {
        $this->toast('Hello world' . $request->get('logo'), ToastType::SUCCESS);

        return back();
    }
}
