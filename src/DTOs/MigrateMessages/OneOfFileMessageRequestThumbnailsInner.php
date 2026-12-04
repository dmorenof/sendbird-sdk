<?php

declare(strict_types=1);

namespace SendbirdSDK\DTOs\MigrateMessages;

final class OneOfFileMessageRequestThumbnailsInner extends \SDKGenerator\Runtime\OneOf
{
    protected const array TYPES = ['string', \SendbirdSDK\DTOs\InnerVariant2DTO::class];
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
