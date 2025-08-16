<?php

namespace App\Repository;

use App\Models\Image;
use App\Models\Review;

class Images
{
    public function getAllGalleryItems(): array
    {
        $firstColumnImages = Image::where('column', 1)
                ->orderBy('sort', 'asc')
                ->get();

        $secondColumnImages = Image::where('column', 2)
                ->orderBy('sort', 'asc')
                ->get();

        $thirdColumnImages = Image::where('column', 3)
                ->orderBy('sort', 'asc')
                ->get();

        $fourthColumnImages = Image::where('column', 4)
                ->orderBy('sort', 'asc')
                ->get();


        return [
          "firstColumnImages" => $firstColumnImages->count() > 0 ? $firstColumnImages->toArray() : [],
          "secondColumnImages" => $secondColumnImages->count() > 0 ? $secondColumnImages->toArray() : [],
          "thirdColumnImages" => $thirdColumnImages->count() > 0 ? $thirdColumnImages->toArray() : [],
          "fourthColumnImages" => $fourthColumnImages->count() > 0 ? $fourthColumnImages->toArray() : [],
        ];
    }
}
