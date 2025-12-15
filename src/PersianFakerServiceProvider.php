<?php
namespace Oveysrostami\LaravelPersianFaker;

use Illuminate\Support\ServiceProvider;
use Faker\Generator as FakerGenerator;

class PersianFakerServiceProvider extends ServiceProvider
{
    public function boot(): void
    {
        $this->app->extend(FakerGenerator::class, function (FakerGenerator $faker) {
            $faker->addProvider(new PersianFakerProvider($faker));
            return $faker;
        });
    }

    public function register()
    {
        //
    }
}
