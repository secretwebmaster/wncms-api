<?php

namespace WncmsApi\Models;

use Wncms\Models\BaseModel;

class ApiToken extends BaseModel
{
    /**
     * ----------------------------------------------------------------------------------------------------
     * Properties
     * ----------------------------------------------------------------------------------------------------
     */
    public static $packageId = 'wncms-api';

    public static $modelKey = 'api_token';

    protected $table = 'api_tokens';

    protected $guarded = [];

    protected $casts = [
        'allowed_ips' => 'array',
    ];

    protected static array $tagMetas = [
        [
            'key'   => 'api_token_tag',
            'short' => 'tag',
        ],
    ];

    public const ICONS = [
        'fontawesome' => 'fa-solid fa-key'
    ];

    public const STATUSES = [
        'active',
        'inactive',
    ];

    /**
     * ----------------------------------------------------------------------------------------------------
     * Relationships
     * ----------------------------------------------------------------------------------------------------
     */
    public function user()
    {
        return $this->belongsTo(wncms()->getModelClass('user'));
    }
}
