<?php

declare(strict_types = 1);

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

namespace Mediadreams\MdNewsPagesClickcount\Domain\Repository;

use Psr\Http\Message\ServerRequestInterface;
use TYPO3\CMS\Core\Http\ApplicationType;
use TYPO3\CMS\Core\Site\Entity\Site;
use TYPO3\CMS\Core\Utility\GeneralUtility;
use TYPO3\CMS\Extbase\Persistence\Generic\Qom\ComparisonInterface;
use TYPO3\CMS\Extbase\Persistence\QueryInterface;
use TYPO3\CMS\Extbase\Persistence\QueryResultInterface;
use TYPO3\CMS\Extbase\Persistence\Repository;

class PageRepository extends Repository
{
    protected $defaultOrderings = [
        'md_news_pages_clickcount_count' => QueryInterface::ORDER_DESCENDING
    ];

    public function findByDoktype(array $doktype): QueryResultInterface
    {
        $query = $this->createQuery();
        $constraints = [];

        $constraints[] = $query->in('doktype', $doktype);
        $constraints[] = $query->greaterThan('md_news_pages_clickcount_count', 0);

        $query->matching($query->logicalAnd(...$constraints));
        return $query->execute();
    }
}
