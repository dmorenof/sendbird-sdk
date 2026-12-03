<?php

declare(strict_types=1);

namespace SendbirdSDK\DTOs\Send;

final class OneOfTextMessageRequestBodyPushMessageTemplate extends \Dmorenof\SdkRuntime\OneOf
{
    protected const array TYPES = ['string', \SendbirdSDK\DTOs\Send\AMessageRequestPushMessageTemplateOneOf::class];
    protected const array SELECTOR = [
        [
            'json' => [
                'string',
            ],
        ],
        [
            'json' => [
                'object',
            ],
        ],
    ];
}
