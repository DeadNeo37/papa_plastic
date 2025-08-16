<?php

namespace App\Services;

use App\Repository\Images;
use App\Repository\Reviews;
use App\Repository\Settings as SettingsRepository;

class LandingView
{
    private SettingsRepository $settingsRepository;
    private Images $imagesRepository;
    private Reviews $reviewsRepository;

    /**
     * @param SettingsRepository $settingsRepository
     * @param Images $imagesRepository
     */
    public function __construct(SettingsRepository $settingsRepository, Images $imagesRepository, Reviews $reviewsRepository)
    {
        $this->settingsRepository = $settingsRepository;
        $this->imagesRepository = $imagesRepository;
        $this->reviewsRepository = $reviewsRepository;
    }

    public function getHeaderFields(): array
    {
        return [
            "logo" => $this->settingsRepository->defineRegion("header")->getStringValue("logoImage")
        ];
    }

    public function getBannerFields(): array
    {
        $this->settingsRepository->defineRegion("banner");

        return [
            "bannerImage" => $this->settingsRepository->getStringValue("bannerImage"),
            "firstLine" => $this->settingsRepository->getStringValue("firstLine"),
            "secondLine" => $this->settingsRepository->getStringValue("secondLine"),
            "thirdLine" => $this->settingsRepository->getStringValue("thirdLine"),
        ];
    }

    public function getAboutUsFields(): array
    {
        $this->settingsRepository->defineRegion("aboutUs");

        return [
            "leftTitle" => $this->settingsRepository->getStringValue("leftTitle"),
            "leftTextArea" => $this->settingsRepository->getStringValue("leftTextArea"),
            "firstLeftItem" => $this->settingsRepository->getStringValue("firstLeftItem"),
            "secondLeftItem" => $this->settingsRepository->getStringValue("secondLeftItem"),
            "leftImage" => $this->settingsRepository->getStringValue("leftImage"),
            "rightTitle" => $this->settingsRepository->getStringValue("rightTitle"),
            "rightTextArea" => $this->settingsRepository->getStringValue("rightTextArea"),
            "firstRightItem" => $this->settingsRepository->getStringValue("firstRightItem"),
            "secondRightItem" => $this->settingsRepository->getStringValue("secondRightItem"),
            "rightImage" => $this->settingsRepository->getStringValue("rightImage"),
        ];
    }

    public function getCommandFields(): array
    {
        $this->settingsRepository->defineRegion("command");

        return [
            "description" => $this->settingsRepository->getStringValue("description"),
            "name_1" => $this->settingsRepository->getStringValue("name_1"),
            "position_1" => $this->settingsRepository->getStringValue("position_1"),
            "name_2" => $this->settingsRepository->getStringValue("name_2"),
            "position_2" => $this->settingsRepository->getStringValue("position_2"),
            "name_3" => $this->settingsRepository->getStringValue("name_3"),
            "position_3" => $this->settingsRepository->getStringValue("position_3"),
            "name_4" => $this->settingsRepository->getStringValue("name_4"),
            "position_4" => $this->settingsRepository->getStringValue("position_4"),
            "photo_1" => $this->settingsRepository->getStringValue("photo_1"),
            "photo_2" => $this->settingsRepository->getStringValue("photo_2"),
            "photo_3" => $this->settingsRepository->getStringValue("photo_3"),
            "photo_4" => $this->settingsRepository->getStringValue("photo_4"),
        ];
    }

    public function getServiceFields(): array
    {
        $this->settingsRepository->defineRegion("services");

        return [
            "title_1" => $this->settingsRepository->getStringValue("title_1"),
            "title_2" => $this->settingsRepository->getStringValue("title_2"),
            "title_3" => $this->settingsRepository->getStringValue("title_3"),
            "title_4" => $this->settingsRepository->getStringValue("title_4"),
        ];
    }

    public function getNewsFields(): array
    {
        $this->settingsRepository->defineRegion("news");

        return [
            "leftMainTitle" => $this->settingsRepository->getStringValue("leftMainTitle"),
            "leftNews_1" => $this->settingsRepository->getStringValue("leftNews_1"),
            "leftDescription_1" => $this->settingsRepository->getStringValue("leftDescription_1"),
            "leftNews_2" => $this->settingsRepository->getStringValue("leftNews_2"),
            "leftDescription_2" => $this->settingsRepository->getStringValue("leftDescription_2"),
            "leftNewsImage_2" => $this->settingsRepository->getStringValue("leftNewsImage_2"),
            "leftNews_3" => $this->settingsRepository->getStringValue("leftNews_3"),
            "leftDescription_3" => $this->settingsRepository->getStringValue("leftDescription_3"),
            "rightMainTitle" => $this->settingsRepository->getStringValue("rightMainTitle"),
            "rightBannerTitle_1" => $this->settingsRepository->getStringValue("rightBannerTitle_1"),
            "rightSubTitleBanner_1" => $this->settingsRepository->getStringValue("rightSubTitleBanner_1"),
            "rightImageBanner_1" => $this->settingsRepository->getStringValue("rightImageBanner_1"),
            "rightBannerTitle_2" => $this->settingsRepository->getStringValue("rightBannerTitle_2"),
            "rightSubTitleBanner_2" => $this->settingsRepository->getStringValue("rightSubTitleBanner_2"),
            "rightImageBanner_2" => $this->settingsRepository->getStringValue("rightImageBanner_2"),
        ];
    }

    public function getGalleryFields(): array
    {
        return [
            "list" => $this->imagesRepository->getAllGalleryItems()
        ];
    }

    public function getClientsFields(): array
    {
        return [];
    }

    public function getFooterFields(): array
    {
        return [];
    }

    public function getReviewsFields(): array
    {
        return [
            "list" => $this->reviewsRepository->getAllReviews()
        ];
    }
}
