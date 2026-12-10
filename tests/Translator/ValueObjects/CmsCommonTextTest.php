<?php

namespace Apie\Tests\Core\Translator\ValueObjects;

use Apie\Core\Translator\ValueObjects\CmsCommonText;
use Apie\Fixtures\TestHelpers\ValueObjectTestCase;

class CmsCommonTextTest extends ValueObjectTestCase
{

    public static function getOpenApiSchemaForCreation(): array
    {
        return [
            'type' => 'string',
            'format' => 'cmscommontext',
            'description' => true,
            'example' => true,
            'pattern' => true,
        ];
    }

    public static function className(): string
    {
        return CmsCommonText::class;
    }

    public static function provideFromNative(): array
    {
        return [
            //(hint|title|left_sidebar_title|login|logout|login_status|right_sidebar_title)
            'tip' => [
                'apie.bounded.test.cms.common.hint',
                'apie.bounded.test.cms.common.hint'
            ],
            'topbar title' => [
                'apie.bounded.test.cms.common.title',
                'apie.bounded.test.cms.common.title',
            ],
            'left sidebar title' => [
                'apie.bounded.test.cms.common.left_sidebar_title',
                'apie.bounded.test.cms.common.left_sidebar_title'
            ],
            'right sidebar title' => [
                'apie.bounded.test.cms.common.right_sidebar_title',
                'apie.bounded.test.cms.common.right_sidebar_title'
            ],
            'login' => [
                'apie.bounded.text.cms.common.login',
                'apie.bounded.text.cms.common.login',
            ],

            'logout' => [
                'apie.bounded.text.cms.common.logout',
                'apie.bounded.text.cms.common.logout',
            ],
            'log in status: logged out' => [
                'apie.bounded.text.cms.common.login_status.unauthenticated',
                'apie.bounded.text.cms.common.login_status.unauthenticated',
            ],
            'log in status: logged in' => [
                'apie.bounded.text.cms.common.login_status.authenticated',
                'apie.bounded.text.cms.common.login_status.authenticated',
            ]
        ];
    }
}
