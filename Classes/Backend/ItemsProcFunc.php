<?php

declare(strict_types=1);

namespace Mediadreams\MdNewsPagesClickcount\Backend;

/**
 * This file is part of the "News/pages click count" Extension for TYPO3 CMS.
 *
 * For the full copyright and license information, please read the
 * LICENSE.txt file that was distributed with this source code.
 *
 * (c) 2025 Christoph Daecke <typo3@mediadreams.org>
 *
 * The TYPO3 project - inspiring people to share!
 */

/**
 * This gets called from page list flexform
 */
class ItemsProcFunc
{
    /**
     * Get `doktype` of pages
     *
     * @param array &$config configuration array
     */
    public function getDoktype(array &$config): void
    {
        foreach ($GLOBALS['TCA']['pages']['columns']['doktype']['config']['items'] as $item) {
            $config['items'][] = [
                'label' => $item['label'],
                'value' => $item['value'],
            ];
        }
    }
}
