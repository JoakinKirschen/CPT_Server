<?php

declare(strict_types=1);

namespace CptLibrary;

/**
 * What a GEF header says of the test (1.14.0): the cone type and method of
 * #MEASUREMENTTEXT= 4 ("E CPT-U": the class, then the method CPT-E, CPT-U
 * or CPT-M, as Structural Canvas writes it) and the company that made the
 * test, the first part of #COMPANYID. Read from the header only (up to
 * #EOH); a CSV upload has none. It reads; it never changes the stored text.
 */
final class GefDetails
{
    /** The longest value of each, as the columns of migration 009 keep them. */
    public const MAX_CONE_TYPE = 100;
    public const MAX_CONTRACTOR = 200;

    private function __construct(
        public readonly ?string $coneType,
        public readonly ?string $method,
        public readonly ?string $contractor,
    ) {
    }

    public static function none(): self
    {
        return new self(null, null, null);
    }

    public static function read(string $format, string $content): self
    {
        if ($format !== 'gef') {
            return self::none();
        }
        $cone = null;
        $company = null;
        foreach (preg_split('/\r\n|\r|\n/', $content) ?: [] as $line) {
            if (preg_match('/^\s*#EOH\s*=/i', $line) === 1) {
                break;
            }
            if ($cone === null && preg_match('/^\s*#MEASUREMENTTEXT\s*=\s*4\s*,\s*([^,]*)/i', $line, $match) === 1) {
                $cone = self::clean($match[1]);
            } elseif ($company === null && preg_match('/^\s*#COMPANYID\s*=\s*([^,]*)/i', $line, $match) === 1) {
                $company = self::clean($match[1]);
            }
        }
        $method = null;
        $coneType = $cone;
        if ($cone !== null && preg_match('/\bCPT-([EUM])\b/i', $cone, $match) === 1) {
            $method = 'CPT-' . strtoupper($match[1]);
            $coneType = self::clean((string)preg_replace('/\bCPT-[EUM]\b/i', ' ', $cone));
        }
        return new self(
            $coneType === null ? null : mb_substr($coneType, 0, self::MAX_CONE_TYPE),
            $method,
            $company === null ? null : mb_substr($company, 0, self::MAX_CONTRACTOR),
        );
    }

    /** The text without control characters and doubled spaces, or null when empty. */
    private static function clean(string $text): ?string
    {
        $text = trim((string)preg_replace('/\s+/u', ' ', (string)preg_replace('/[\x00-\x1F\x7F]+/', ' ', $text)));
        return $text === '' ? null : $text;
    }
}
