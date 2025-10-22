<?php

defined('TYPO3') or die();

$fields = [

    'md_news_pages_clickcount_count' => [
        'exclude' => true,
        'label' => 'LLL:EXT:md_news_pages_clickcount/Resources/Private/Language/locallang_db.xlf:tx_mdnewspagesclickcount_domain_model_news.md_news_pages_clickcount_count',
        'config' => [
            'type' => 'number',
            'size' => 4,
        ]
    ],

];

\TYPO3\CMS\Core\Utility\ExtensionManagementUtility::addTCAcolumns(
    'pages',
    $fields
);
