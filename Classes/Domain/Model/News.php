<?php
declare(strict_types=1);

namespace Mediadreams\MdNewsPagesClickcount\Domain\Model;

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
 * Extend news model of ext:news
 */
class News extends \GeorgRinger\News\Domain\Model\News
{

    /**
     * Number of views of news record.
     *
     * @var int
     */
    protected $mdNewsPagesClickcountCount = 0;

    /**
     * Returns the mdNewsPagesClickcountCount
     *
     * @return int $mdNewsPagesClickcountCount
     */
    public function getMdNewsPagesClickcountCount()
    {
        return $this->mdNewsPagesClickcountCount;
    }

    /**
     * Sets the mdNewsPagesClickcountCount
     *
     * @param int $mdNewsPagesClickcountCount
     * @return void
     */
    public function setMdNewsPagesClickcountCount($mdNewsPagesClickcountCount)
    {
        $this->mdNewsPagesClickcountCount = $mdNewsPagesClickcountCount;
    }

    /**
     * add click
     *
     * @return void
     */
    public function addClick()
    {
        $this->mdNewsPagesClickcountCount++;
    }
}
