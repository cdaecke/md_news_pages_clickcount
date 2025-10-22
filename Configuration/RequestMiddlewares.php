<?php

use Mediadreams\MdNewsPagesClickcount\Middleware\CountMiddleware;

return [
    'frontend' => [
        'md/news-pages-clickcount/count' => [
            'target' => CountMiddleware::class,
            'after' => [
                'typo3/cms-core/normalized-params-attribute',
                'typo3/cms-frontend/backend-user-authentication',
            ],
            'before' => [
                'typo3/cms-frontend/eid',
            ],
        ],
    ],
];
