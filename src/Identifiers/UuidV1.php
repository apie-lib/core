<?php
namespace Apie\Core\Identifiers;

use Apie\Core\Attributes\FakeMethod;
use Ramsey\Uuid\Uuid as RamseyUuid;

#[FakeMethod("createRandom")]
class UuidV1 extends Uuid
{
    protected static function getUuidVersion(): ?int
    {
        return 1;
    }

    public static function createRandom(): self
    {
        return static::fromNative(RamseyUuid::uuid1()->toString());
    }
}
