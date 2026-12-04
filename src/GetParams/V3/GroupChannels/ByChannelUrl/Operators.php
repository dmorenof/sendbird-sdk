<?php

declare(strict_types=1);

namespace SendbirdSDK\GetParams\V3\GroupChannels\ByChannelUrl;

final class Operators extends \SDKGenerator\Runtime\DTO
{
    public const array OPERATION_FIELDS = [
        'path' => [],
        'query' => [
            'limit' => 'limit',
            'token' => 'token',
        ],
        'header' => [
            'api-token' => 'apiToken',
        ],
    ];

    protected const array PROPERTY_MAP = [
        'api-token' => 'apiToken',
    ];
    protected const array WIRE_PROPERTY_MAP = [
        'apiToken' => 'api-token',
    ];

    public ?string $apiToken;
    public ?int $limit;
    public ?string $token;
}
