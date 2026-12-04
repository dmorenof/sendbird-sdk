<?php

declare(strict_types=1);

namespace SendbirdSDK\DTOs\MigrateMessages;

final class OneOfRequestMessagesInner extends \SDKGenerator\Runtime\OneOf
{
    protected const array TYPES = [\SendbirdSDK\DTOs\MigrateMessages\TextMessage\Request::class, \SendbirdSDK\DTOs\MigrateMessages\FileMessage\Request::class, \SendbirdSDK\DTOs\MigrateMessages\AdminMessage\Request::class];
    protected const array SELECTOR = [
        [
            'json' => [
                'object',
            ],
            'required' => [
                'message',
                'message_type',
                'timestamp',
                'user_id',
            ],
            'enum' => [
                'message_type' => [
                    'MESG',
                ],
            ],
        ],
        [
            'json' => [
                'object',
            ],
            'required' => [
                'message_type',
                'timestamp',
                'url',
                'user_id',
            ],
            'enum' => [
                'message_type' => [
                    'FILE',
                ],
            ],
        ],
        [
            'json' => [
                'object',
            ],
            'required' => [
                'message',
                'message_type',
                'timestamp',
            ],
            'enum' => [
                'message_type' => [
                    'ADMM',
                ],
            ],
        ],
    ];
}
