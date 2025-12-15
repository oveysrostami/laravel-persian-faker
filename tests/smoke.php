<?php

declare(strict_types=1);

require __DIR__ . '/../vendor/autoload.php';

use Faker\Factory;
use Oveysrostami\LaravelPersianFaker\PersianFakerProvider;

$faker = Factory::create('fa_IR');
$faker->addProvider(new PersianFakerProvider($faker));

$fullName = $faker->persianFullName();
$mobile = $faker->iranianMobile();
$phone = $faker->iranianPhone();
$nationalCode = $faker->iranianNationalCode();
$word = $faker->persianWord();
$sentence = $faker->persianSentence();
$paragraph = $faker->persianParagraph();
$province = $faker->persianProvince();
$city = $faker->persianCity($province);
$address = $faker->persianAddress();
$postalCode = $faker->persianPostalCode();
$addressNoPostal = $faker->persianAddressWithOptions(['postal_code' => false]);
$company = $faker->persianCompanyName();
$brand = $faker->persianBrandName();
$bank = $faker->iranianBankName();
$cardMellat = $faker->iranianCardNumber('بانک ملت');
$cardRandom = $faker->iranianCardNumber();
$shebaMellat = $faker->iranianSheba('بانک ملت');
$shebaRandom = $faker->iranianSheba();
$jobTitle = $faker->persianJobTitle();
$profession = $faker->persianProfession();

assert(mb_strlen($fullName) > 2, 'Full name should be generated');
assert((bool) preg_match('/^09\\d{9}$/u', $mobile), 'Mobile number should start with 09 and have 11 digits');
assert((bool) preg_match('/^0\\d{10}$/u', $phone), 'Phone number should start with 0 and have 11 digits');
assert(PersianFakerProvider::validateIranianNationalCode($nationalCode), 'National code should be valid');
assert(mb_strlen($word) > 0, 'Word should be generated');
assert(mb_strlen($sentence) > 0 && str_contains($sentence, ' '), 'Sentence should contain words');
assert(mb_strlen($paragraph) > 0 && str_contains($paragraph, '.'), 'Paragraph should contain sentences');
assert(mb_strlen($province) > 0, 'Province should be generated');
assert(mb_strlen($city) > 0, 'City should be generated');
assert(mb_strlen($address) > 0 && str_contains($address, 'پلاک'), 'Address should contain plaque');
assert((bool) preg_match('/^[1-9]\\d{9}$/', $postalCode), 'Postal code should be 10 digits and not start with zero');
assert(!str_contains($addressNoPostal, 'کد پستی'), 'Address without postal code should omit it');
assert(mb_strlen($company) > 0, 'Company name should be generated');
assert(mb_strlen($brand) > 0, 'Brand name should be generated');
assert(mb_strlen($bank) > 0, 'Bank name should be generated');
assert(str_starts_with($cardMellat, '610433'), 'Mellat card should start with its BIN');
assert(strlen($cardMellat) === 16 && luhnValidate($cardMellat), 'Mellat card should be 16 digits and Luhn valid');
assert(strlen($cardRandom) === 16 && luhnValidate($cardRandom), 'Random card should be 16 digits and Luhn valid');
assert(str_starts_with($shebaMellat, 'IR'), 'Sheba should start with IR');
assert(strlen($shebaMellat) === 26, 'Sheba should be 26 characters');
assert(validateSheba($shebaMellat), 'Sheba Mellat should be valid');
assert(validateSheba($shebaRandom), 'Random Sheba should be valid');
assert(mb_strlen($jobTitle) > 0, 'Job title should be generated');
assert(mb_strlen($profession) > 0, 'Profession should be generated');

echo "Persian faker smoke test passed.\n";

function luhnValidate(string $number): bool
{
    if (!ctype_digit($number)) {
        return false;
    }

    $digits = array_map('intval', array_reverse(str_split($number)));
    $sum = 0;

    foreach ($digits as $index => $digit) {
        if ($index % 2 === 1) {
            $digit *= 2;
            if ($digit > 9) {
                $digit -= 9;
            }
        }
        $sum += $digit;
    }

    return $sum % 10 === 0;
}

function validateSheba(string $sheba): bool
{
    if (!preg_match('/^IR\\d{24}$/', $sheba)) {
        return false;
    }

    $rearranged = substr($sheba, 4) . 'IR' . substr($sheba, 2, 2);
    $numeric = '';

    for ($i = 0; $i < strlen($rearranged); $i++) {
        $char = $rearranged[$i];
        if (ctype_alpha($char)) {
            $numeric .= (ord($char) - 55);
        } else {
            $numeric .= $char;
        }
    }

    return mod97($numeric) === 1;
}

function mod97(string $number): int
{
    $remainder = 0;
    $length = strlen($number);

    for ($i = 0; $i < $length; $i++) {
        $remainder = ($remainder * 10 + (int) $number[$i]) % 97;
    }

    return $remainder;
}
