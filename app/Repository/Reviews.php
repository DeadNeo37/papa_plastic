<?php

namespace App\Repository;

use App\Models\Review;

class Reviews
{
    public function getAllReviews(): array
    {
        $reviewsCollection = Review::orderBy('sort', 'asc')->get();

        if ($reviewsCollection->count() > 0) {
            return $reviewsCollection->toArray();
        }

        return [];
    }
}
