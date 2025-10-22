<?php
declare(strict_types=1);

return [
    \Mediadreams\MdNewsPagesClickcount\Domain\Model\Page::class => [
        'tableName' => 'pages',
    ],

    \Mediadreams\MdNewsPagesClickcount\Domain\Model\News::class => [
        'tableName' => 'tx_news_domain_model_news',
    ],
];
