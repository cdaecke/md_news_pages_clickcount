<?php

defined('TYPO3') or die();

use Mediadreams\MdNewsPagesClickcount\Controller\PageController;
use TYPO3\CMS\Extbase\Utility\ExtensionUtility;

call_user_func(
    function () {
        /**
         * Add page TSConfig
         */
        \TYPO3\CMS\Core\Utility\ExtensionManagementUtility::addPageTSConfig(
            '<INCLUDE_TYPOSCRIPT: source="FILE:EXT:md_news_pages_clickcount/Configuration/page.tsconfig">'
        );

        /**
         * Register this extension with ext:news
         */
        $GLOBALS['TYPO3_CONF_VARS']['EXT']['news']['classes']['Domain/Model/News'][] = 'md_news_pages_clickcount';

        /**
         * Add translations to news `locallang_be`
         */
        $GLOBALS['TYPO3_CONF_VARS']
            ['SYS']
            ['locallangXMLOverride']
            ['EXT:news/Resources/Private/Language/locallang_be.xlf']
            [] = 'EXT:md_news_pages_clickcount/Resources/Private/Language/Overrides/news_locallang_be.xlf';

        /**
         * Register the plugin for displaying a list of pages, sorted by clicks
         */
        ExtensionUtility::configurePlugin(
            'MdNewsPagesClickcount',
            'PageList',
            [PageController::class => 'list'],
            [PageController::class => 'list'],
            ExtensionUtility::PLUGIN_TYPE_CONTENT_ELEMENT,
        );

    }
);
