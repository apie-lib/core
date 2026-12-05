<?php
namespace Apie\Core\Attributes;

use Attribute;

/**
 * Specifies a static method on the same class as the annotated method that returns default values for a CMS form.
 * It must return an array with the method parameter names as keys. Every value is serialized with the Apie serializer.
 */
#[Attribute(Attribute::TARGET_METHOD)]
final class PrefillMethod
{
    public function __construct(public readonly string $methodName)
    {
    }
}
