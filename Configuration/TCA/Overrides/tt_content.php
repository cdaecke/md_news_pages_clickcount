<?php

defined('TYPO3') or die();

use TYPO3\CMS\Core\Utility\ExtensionManagementUtility;
use TYPO3\CMS\Extbase\Utility\ExtensionUtility;

(static function (): void {
    $pluginSignature = ExtensionUtility::registerPlugin(
        'MdNewsPagesClickcount',
        'PageList',
        'LLL:EXT:md_news_pages_clickcount/Resources/Private/Language/locallang.xlf:mdnewspagesclickcount_pagelist.title',
        'md_news_pages_clickcount-plugin-list',
        'default',
        'LLL:EXT:md_news_pages_clickcount/Resources/Private/Language/locallang.xlf:mdnewspagesclickcount_pagelist.description',
    );

    ExtensionManagementUtility::addPiFlexFormValue(
        '*',
        'FILE:EXT:md_news_pages_clickcount/Configuration/FlexForms/plugin_pagelist.xml',
        $pluginSignature
    );

    ExtensionManagementUtility::addToAllTCAtypes(
        'tt_content',
        '--div--;LLL:EXT:frontend/Resources/Private/Language/locallang_ttc.xlf:tabs.plugin,pi_flexform,pages,recursive',
        $pluginSignature,
        'after:palette:headers',
    );
})();
