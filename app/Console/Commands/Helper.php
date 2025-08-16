<?php

namespace App\Console\Commands;

use App\DataAccess\Settings;
use App\Repository\Images;
use App\Repository\Reviews;
use Illuminate\Console\Command;

class Helper extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'helper';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Command description';

    /**
     * Execute the console command.
     */
    public function handle(Settings $settings, Reviews $reviews, Images $images)
    {

        print_r($reviews->getAllReviews());
        print_r($images->getAllReviews());
        /*$settings
            ->setRegion('header')
            ->setStringValue(
                "header",
                 'second',
            );

        $settings
            ->setRegion('body')
            ->setArrayValue(
                "header",
                ['second', 'zxczxczxc'],
            );

        $settings
            ->setRegion('footer')
            ->setBoolValue(
                "header",
                true,
            );*/

        return Command::SUCCESS;
    }
}
