<?php

namespace Oveysrostami\LaravelPersianFaker\Data;

class DataStore
{
    private static ?array $names = null;
    private static ?array $phones = null;
    private static ?array $lorem = null;
    private static ?array $locations = null;
    private static ?array $companies = null;
    private static ?array $banks = null;
    private static ?array $bankBins = null;
    private static ?array $jobs = null;

    public static function names(): array
    {
        if (self::$names === null) {
            self::$names = require __DIR__ . '/../../resources/data/names.php';
        }

        return self::$names;
    }

    public static function phones(): array
    {
        if (self::$phones === null) {
            self::$phones = require __DIR__ . '/../../resources/data/phones.php';
        }

        return self::$phones;
    }

    public static function lorem(): array
    {
        if (self::$lorem === null) {
            self::$lorem = require __DIR__ . '/../../resources/data/lorem.php';
        }

        return self::$lorem;
    }

    public static function locations(): array
    {
        if (self::$locations === null) {
            self::$locations = require __DIR__ . '/../../resources/data/locations.php';
        }

        return self::$locations;
    }

    public static function companies(): array
    {
        if (self::$companies === null) {
            self::$companies = require __DIR__ . '/../../resources/data/companies.php';
        }

        return self::$companies;
    }

    public static function banks(): array
    {
        if (self::$banks === null) {
            self::$banks = require __DIR__ . '/../../resources/data/banks.php';
        }

        return self::$banks;
    }

    public static function bankBins(): array
    {
        if (self::$bankBins === null) {
            self::$bankBins = require __DIR__ . '/../../resources/data/bank_bins.php';
        }

        return self::$bankBins;
    }

    public static function jobs(): array
    {
        if (self::$jobs === null) {
            self::$jobs = require __DIR__ . '/../../resources/data/jobs.php';
        }

        return self::$jobs;
    }
}
