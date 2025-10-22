<?php

defined('TYPO3') or die();

\TYPO3\CMS\Core\Utility\ExtensionManagementUtility::addStaticFile(
    'md_news_pages_clickcount',
    'Configuration/TypoScript',
    'News/pages click count'
);
