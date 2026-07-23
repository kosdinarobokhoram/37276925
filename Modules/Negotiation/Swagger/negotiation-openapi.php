<?php

return [
    'openapi' => '3.0.0',
    'info' => [
        'title' => 'Negotiation Module API',
        'version' => '1.0.0',
        'description' => 'REST API for advertisement-based negotiation and offer workflows.',
    ],
    'paths' => [
        '/api/negotiations' => [
            'get' => [
                'summary' => 'List negotiations',
                'responses' => [
                    '200' => ['description' => 'Successful response'],
                ],
            ],
        ],
        '/api/advertisements/{uuid}/negotiations' => [
            'post' => [
                'summary' => 'Create negotiation for advertisement',
                'responses' => [
                    '200' => ['description' => 'Successful response'],
                ],
            ],
        ],
        '/api/negotiations/{uuid}/offers' => [
            'post' => [
                'summary' => 'Create negotiation offer',
                'responses' => [
                    '200' => ['description' => 'Successful response'],
                ],
            ],
        ],
    ],
];
