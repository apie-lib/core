<?php

namespace Apie\Core\Translator\ValueObjects;

use Apie\Core\Attributes\Description;
use Apie\Core\Attributes\ExampleValue;

#[Description('Common general text in apie CMS')]
#[ExampleValue('apie.bounded.test.cms.common.right_sidebar_title')]
class CmsCommonText extends AbstractTranslation
{
    private const FALLBACK = [
        'cms.common.title' => 'CMS',
        'cms.common.right_sidebar_title' => 'Quick action',
        'cms.common.left_sidebar_title' => 'Navigation',
        'cms.common.hint' => '💡 Tip: Your admin can give good tips here.'
    ];
    protected const MIDDLE_REGEX = 'cms\.common\.(hint|title|left_sidebar_title|login|logout|login_status|right_sidebar_title)';

    public function getFallbackText(): string
    {
        if ($this->middleSection === 'cms.common.login_status') {
            return $this->suffix->getAuthenticated() ? 'Authenticated' : 'Unauthenticated';
        }
        return self::FALLBACK[$this->middleSection] ?? $this->humanizeLastSegment($this->middleSection);
    }
}
