<?php
namespace Apie\Core\Translator\ValueObjects;

use Apie\Core\Attributes\Description;
use Apie\Core\Attributes\ExampleValue;
use Apie\Core\BoundedContext\BoundedContextId;
use Apie\Core\Identifiers\SnakeCaseSlug;
use Apie\Core\Lists\ItemHashmap;
use ReflectionClass;

#[Description('Title of the browser tab/window. The resource (if any) is part of the prefix.')]
#[ExampleValue('apie.bounded.test.resource.user.browser.title.overview.authenticated')]
class BrowserTitle extends AbstractTranslation
{
    protected const MIDDLE_REGEX = 'browser\.title\.(dashboard|overview|detail|create|modify|remove|action\.:action|action|action_result|error)';

    public function getFallbackText(): string
    {
        $resource = $this->prefix->getResourceIdentifier();
        $resource = $resource ? ucfirst($resource->humanize()) : '';
        $id = $this->getPlaceholders()['id'] ?? null;
        $page = substr($this->middleSection, strlen('browser.title.'));
        if (str_starts_with($page, 'action.')) {
            return ucfirst(SnakeCaseSlug::fromText($this->getPlaceholders()['action'] ?? substr($page, 7))->humanize());
        }

        return match ($page) {
            'dashboard' => 'Dashboard',
            'overview' => trim($resource . ' overview'),
            'detail' => trim($resource . ' details' . ($id !== null ? ' of ' . $id : '')),
            'create' => trim('Create ' . $resource),
            'modify' => trim('Modify ' . $resource),
            'remove' => trim('Remove ' . $resource),
            'action' => 'Form',
            'action_result' => 'Action result',
            'error' => 'Error',
            default => $this->humanizeLastSegment($this->middleSection),
        };
    }

    /**
     * @param ReflectionClass<covariant object>|null $resource
     * @param array<string, string> $placeholders
     */
    private static function createFor(
        string $page,
        ?BoundedContextId $boundedContextId,
        ?ReflectionClass $resource = null,
        array $placeholders = []
    ): static {
        return new static(
            new TranslationStringPrefix($boundedContextId, $resource ? SnakeCaseSlug::fromClass($resource) : null),
            'browser.title.' . $page,
            new TranslationStringSuffix(),
            new ItemHashmap($placeholders)
        );
    }

    public static function createDashboard(?BoundedContextId $boundedContextId = null): static
    {
        return self::createFor('dashboard', $boundedContextId);
    }

    /**
     * @param ReflectionClass<covariant object>|null $resource
     */
    public static function createResourceOverview(?BoundedContextId $boundedContextId = null, ?ReflectionClass $resource = null): static
    {
        return self::createFor('overview', $boundedContextId, $resource);
    }

    /**
     * @param ReflectionClass<covariant object>|null $resource
     */
    public static function createResourceDetail(
        ?BoundedContextId $boundedContextId = null,
        ?ReflectionClass $resource = null,
        ?string $id = null
    ): static {
        return self::createFor('detail', $boundedContextId, $resource, array_filter(['id' => $id]));
    }

    /**
     * @param ReflectionClass<covariant object>|null $resource
     */
    public static function createResourceCreate(?BoundedContextId $boundedContextId = null, ?ReflectionClass $resource = null): static
    {
        return self::createFor('create', $boundedContextId, $resource);
    }

    /**
     * @param ReflectionClass<covariant object>|null $resource
     */
    public static function createResourceModify(?BoundedContextId $boundedContextId = null, ?ReflectionClass $resource = null): static
    {
        return self::createFor('modify', $boundedContextId, $resource);
    }

    /**
     * @param ReflectionClass<covariant object>|null $resource
     */
    public static function createResourceRemove(?BoundedContextId $boundedContextId = null, ?ReflectionClass $resource = null): static
    {
        return self::createFor('remove', $boundedContextId, $resource);
    }

    /**
     * @param ReflectionClass<covariant object>|null $resource
     */
    public static function createAction(
        ?BoundedContextId $boundedContextId,
        ?string $action,
        ?ReflectionClass $resource = null,
        ?string $id = null
    ): static {
        if ($action === null || $action === '') {
            return self::createFor('action', $boundedContextId, $resource);
        }
        $slug = SnakeCaseSlug::fromText($action)->toNative();
        return self::createFor(
            'action.' . $slug,
            $boundedContextId,
            $resource,
            array_filter(['action' => $slug, 'id' => $id])
        );
    }

    public static function createActionResult(?BoundedContextId $boundedContextId = null): static
    {
        return self::createFor('action_result', $boundedContextId);
    }

    public static function createError(?BoundedContextId $boundedContextId = null): static
    {
        return self::createFor('error', $boundedContextId);
    }
}
