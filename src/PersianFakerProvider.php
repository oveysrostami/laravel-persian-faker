<?php
namespace Oveysrostami\LaravelPersianFaker;

use Faker\Provider\Base;
use Oveysrostami\LaravelPersianFaker\Data\DataStore;
use Random\RandomException;

class PersianFakerProvider extends Base
{
    public function persianFirstName(?string $gender = null)
    {
        $names = DataStore::names();

        $pool = match ($gender) {
            'male' => $names['male'],
            'female' => $names['female'],
            default => array_merge($names['male'], $names['female']),
        };

        return static::randomElement($pool);
    }

    public function persianLastName()
    {
        $names = DataStore::names();

        return static::randomElement($names['last']);
    }

    public function persianFullName(?string $gender = null): string
    {
        return $this->persianFirstName($gender) . ' ' . $this->persianLastName();
    }

    public function iranianMobile(): string
    {
        $phones = DataStore::phones();
        $prefix = static::randomElement($phones['mobile_prefixes']);

        return $prefix . static::numerify('#######');
    }

    public function iranianPhone(): string
    {
        $phones = DataStore::phones();
        $areaCode = static::randomElement($phones['area_codes']);

        return $areaCode . static::numerify('########');
    }

    public function iranianNationalCode(): string
    {
        do {
            $base = static::numerify('#########'); // 9 digits
        } while (self::hasAllRepeatingDigits($base));

        $checkDigit = self::calculateNationalCheckDigit($base);

        return $base . $checkDigit;
    }

    public static function validateIranianNationalCode(string $code): bool
    {
        if (!preg_match('/^\\d{10}$/', $code)) {
            return false;
        }

        if (self::hasAllRepeatingDigits($code)) {
            return false;
        }

        $base = substr($code, 0, 9);
        $checkDigit = (int) $code[9];

        return self::calculateNationalCheckDigit($base) === $checkDigit;
    }

    private static function calculateNationalCheckDigit(string $base): int
    {
        $digits = array_map('intval', str_split($base));
        $sum = 0;

        foreach ($digits as $index => $digit) {
            $sum += $digit * (10 - $index);
        }

        $remainder = $sum % 11;

        return $remainder < 2 ? $remainder : 11 - $remainder;
    }

    private static function hasAllRepeatingDigits(string $digits): bool
    {
        return count(array_unique(str_split($digits))) === 1;
    }

    public function persianWord(): string
    {
        $words = DataStore::lorem();

        return static::randomElement($words);
    }

    /**
     * @return string[]|string
     */
    public function persianWords(int $nb = 3, bool $asText = false): array|string
    {
        $words = DataStore::lorem();

        $words = static::randomElements($words, $nb);

        return $asText ? implode(' ', $words) : $words;
    }

    public function persianSentence(int $nbWords = 6, bool $variableNbWords = true): string
    {
        $nbWords = $variableNbWords ? self::randomizeNbElements($nbWords) : $nbWords;
        $words = $this->persianWords($nbWords);

        return implode(' ', $words) . '.';
    }

    public function persianSentences(int $nb = 3): array
    {
        $sentences = [];

        for ($i = 0; $i < $nb; $i++) {
            $sentences[] = $this->persianSentence();
        }

        return $sentences;
    }

    public function persianParagraph(int $nbSentences = 3, bool $variableNbSentences = true): string
    {
        $nbSentences = $variableNbSentences ? self::randomizeNbElements($nbSentences) : $nbSentences;
        $sentences = $this->persianSentences($nbSentences);

        return implode(' ', $sentences);
    }

    public function persianParagraphs(int $nb = 3): array
    {
        $paragraphs = [];

        for ($i = 0; $i < $nb; $i++) {
            $paragraphs[] = $this->persianParagraph();
        }

        return $paragraphs;
    }

    private static function randomizeNbElements(int $nbElements): int
    {
        return (int) ($nbElements * static::numberBetween(60, 140) / 100);
    }

    public function persianProvince(): string
    {
        $locations = DataStore::locations();

        return static::randomElement($locations['provinces']);
    }

    public function persianCity(?string $province = null): string
    {
        $locations = DataStore::locations();

        if ($province !== null && isset($locations['cities'][$province])) {
            return static::randomElement($locations['cities'][$province]);
        }

        $province = static::randomElement($locations['provinces']);

        return static::randomElement($locations['cities'][$province]);
    }

    public function persianStreet(): string
    {
        $locations = DataStore::locations();

        return static::randomElement($locations['streets']);
    }

    public function persianAddress(): string
    {
        return $this->persianAddressWithOptions();
    }

    public function persianAddressWithOptions(array $options = []): string
    {
        $defaults = [
            'province' => null,
            'city' => null,
            'street' => null,
            'plaque' => null,
            'unit' => null,
            'postal_code' => null,
            'randomize_missing' => false,
        ];

        $options = array_merge($defaults, $options);

        /**
         * @throws RandomException
         */
        $shouldInclude = function (string $key) use ($options): bool {
            if ($options[$key] !== null) {
                return (bool) $options[$key];
            }

            if ($options['randomize_missing']) {
                return (bool) random_int(0, 1);
            }

            return true;
        };

        $segments = [];
        $province = null;

        if ($shouldInclude('province')) {
            $province = $this->persianProvince();
            $segments[] = $province;
        }

        if ($shouldInclude('city')) {
            $city = $this->persianCity($province);
            $segments[] = $city;
        }

        if ($shouldInclude('street')) {
            $segments[] = 'خیابان ' . $this->persianStreet();
        }

        if ($shouldInclude('plaque')) {
            $segments[] = 'پلاک ' . static::numerify('##');
        }

        if ($shouldInclude('unit')) {
            $segments[] = 'واحد ' . static::numerify('#');
        }

        if ($shouldInclude('postal_code')) {
            $segments[] = 'کد پستی ' . $this->persianPostalCode();
        }

        return implode('، ', $segments);
    }

    public function persianPostalCode(): string
    {
        do {
            $code = static::numberBetween(1, 9) . static::numerify('####') . static::numerify('#####');
        } while (self::hasAllRepeatingDigits($code) || substr($code, 5) === '0000');

        return $code;
    }

    public function persianCompanyName(): string
    {
        $data = DataStore::companies();

        return static::randomElement($data['company_names']);
    }

    public function persianBrandName(): string
    {
        $data = DataStore::companies();

        return static::randomElement($data['brand_names']);
    }

    public function iranianBankName(): string
    {
        $banks = DataStore::banks();

        return static::randomElement($banks['banks']);
    }

    public function iranianCardNumber(?string $bankName = null): string
    {
        $bins = DataStore::bankBins();

        if ($bankName !== null && isset($bins[$bankName])) {
            $bin = static::randomElement($bins[$bankName]);
        } else {
            $bankName = static::randomElement(array_keys($bins));
            $bin = static::randomElement($bins[$bankName]);
        }

        $bodyLength = 15 - strlen($bin);
        $body = $bin . static::numerify(str_repeat('#', $bodyLength));
        $checkDigit = self::luhnCheckDigit($body);

        return $body . $checkDigit;
    }

    private static function luhnCheckDigit(string $number): int
    {
        $digits = array_map('intval', array_reverse(str_split($number)));
        $sum = 0;

        foreach ($digits as $index => $digit) {
            if ($index % 2 === 0) {
                $digit *= 2;
                if ($digit > 9) {
                    $digit -= 9;
                }
            }

            $sum += $digit;
        }

        return (10 - ($sum % 10)) % 10;
    }

    public function iranianSheba(?string $bankName = null): string
    {
        $bins = DataStore::bankBins();
        $banks = array_keys($bins);

        if ($bankName === null || !isset($bins[$bankName])) {
            $bankName = static::randomElement($banks);
        }

        // Map bank name to 3-digit bank code (fallback random if missing)
        $bankCode = self::bankCodeFromBin($bankName, $bins[$bankName] ?? null);
        $customerId = static::numerify(str_repeat('#', 19)); // account/customer identifier (total BBAN length 22)

        // Construct without checksum: IR00 + bankCode + customerId
        $shebaNoCheck = $bankCode . $customerId;
        $checkDigits = self::calculateShebaCheckDigits($shebaNoCheck);

        return 'IR' . $checkDigits . $shebaNoCheck;
    }

    private static function bankCodeFromBin(string $bankName, ?array $bankBins): string
    {
        $map = [
            'بانک ملی ایران' => '017',
            'بانک سپه' => '015',
            'بانک ملت' => '012',
            'بانک صادرات ایران' => '019',
            'بانک تجارت' => '018',
            'بانک رفاه کارگران' => '013',
            'بانک مسکن' => '014',
            'بانک کشاورزی' => '016',
            'بانک صنعت و معدن' => '020',
            'بانک توسعه تعاون' => '022',
            'بانک توسعه صادرات ایران' => '020',
            'بانک پاسارگاد' => '057',
            'بانک پارسیان' => '054',
            'بانک سامان' => '056',
            'بانک اقتصاد نوین' => '055',
            'بانک کارآفرین' => '053',
            'بانک سینا' => '059',
            'بانک خاورمیانه' => '058',
            'بانک آینده' => '062',
            'بانک شهر' => '061',
            'بانک دی' => '066',
            'بانک ایران زمین' => '069',
            'بانک گردشگری' => '064',
            'بانک سرمایه' => '060',
            'بانک قوامین' => '052',
            'بانک انصار' => '063',
            'بانک مهر اقتصاد' => '052',
            'بانک قرض‌الحسنه مهر ایران' => '051',
            'بانک قرض‌الحسنه رسالت' => '065',
            'پست بانک ایران' => '021',
        ];

        if (isset($map[$bankName])) {
            return $map[$bankName];
        }

        // Fallback: use first BIN if available, else random 3-digit
        if ($bankBins && count($bankBins) > 0) {
            return substr($bankBins[0], 0, 3);
        }

        return (string) static::numberBetween(100, 999);
    }

    private static function calculateShebaCheckDigits(string $bban): string
    {
        $replacement = $bban . '1827' . '00'; // IR => 18 27, then 00 for checksum placeholder
        $numericString = '';

        for ($i = 0; $i < strlen($replacement); $i++) {
            $char = $replacement[$i];
            if (ctype_alpha($char)) {
                $numericString .= (ord($char) - 55);
            } else {
                $numericString .= $char;
            }
        }

        $mod = self::mod97($numericString);
        $checkDigits = 98 - $mod;

        return str_pad((string) $checkDigits, 2, '0', STR_PAD_LEFT);
    }

    private static function mod97(string $number): int
    {
        $remainder = 0;
        $length = strlen($number);

        for ($i = 0; $i < $length; $i++) {
            $remainder = ($remainder * 10 + (int) $number[$i]) % 97;
        }

        return $remainder;
    }

    public function persianJobTitle(): string
    {
        $jobs = DataStore::jobs();

        return static::randomElement($jobs['titles']);
    }

    public function persianProfession(): string
    {
        $jobs = DataStore::jobs();

        return static::randomElement($jobs['professions']);
    }
}
