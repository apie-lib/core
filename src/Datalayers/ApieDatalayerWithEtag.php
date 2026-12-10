<?php
namespace Apie\Core\Datalayers;

use Apie\Core\BoundedContext\BoundedContextId;
use Apie\Core\Entities\EntityInterface;
use ReflectionClass;

/**
 * Implement this interface to a data layer class to provide an etag value for a resource class.
 */
interface ApieDatalayerWithEtag
{
    /**
     * Returns a value that changes with every operation on the resource class in the bounded context or null if there is none.
     *
     * @param ReflectionClass<covariant EntityInterface> $class
     */
    public function getEtag(ReflectionClass $class, BoundedContextId $boundedContextId): ?string;
}
