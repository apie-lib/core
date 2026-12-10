<?php
namespace Apie\Core\Identifiers;

use Apie\Core\Attributes\Description;
use Apie\Core\ValueObjects\Interfaces\HasRegexValueObjectInterface;
use Apie\Core\ValueObjects\IsStringWithRegexValueObject;
use GMP;

#[Description('Uuid written in 8-4-4-4-12 text format')]
class Uuid implements HasRegexValueObjectInterface
{
    use IsStringWithRegexValueObject;

    /**
     * Returns the version that is stored in the first hex digit of the third group, or null to allow any version.
     */
    protected static function getUuidVersion(): ?int
    {
        return null;
    }

    public static function getRegularExpression(): string
    {
        $version = static::getUuidVersion();
        $versionPattern = $version === null ? '[a-f0-9]' : dechex($version);
        return '/^[a-f0-9]{8}\-[a-f0-9]{4}\-' . $versionPattern . '[a-f0-9]{3}\-[a-f0-9]{4}\-[a-f0-9]{12}$/';
    }

    public static function generateFromInteger(int|string|GMP $number): static
    {
        if (is_int($number) && $number <= 0xFFFFFFFFFFFF) {
            $uuid = sprintf(
                '00000000-0000-0000-0000-%012x',
                $number
            );
        } else {
            $hex = gmp_strval(gmp_init($number, 10), 16);
            $hex = str_pad($hex, 32, '0', STR_PAD_LEFT);
            $uuid = sprintf(
                '%s-%s-%s-%s-%s',
                substr($hex, 0, 8),
                substr($hex, 8, 4),
                substr($hex, 12, 4),
                substr($hex, 16, 4),
                substr($hex, 20, 12)
            );
        }
        $version = static::getUuidVersion();
        if ($version !== null) {
            $uuid = substr_replace($uuid, dechex($version), 14, 1);
        }
        return static::fromNative($uuid);
    }
}
