<?php

declare(strict_types=1);

namespace Mediadreams\MdNewsPagesClickcount\Controller;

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

use Mediadreams\MdNotifications\Domain\Repository\NotificationRepository;
use TYPO3\CMS\Core\Pagination\SlidingWindowPagination;
use TYPO3\CMS\Core\Utility\GeneralUtility;
use TYPO3\CMS\Extbase\Pagination\QueryResultPaginator;
use TYPO3\CMS\Extbase\Persistence\Generic\QueryResult;

abstract class AbstractController extends \TYPO3\CMS\Extbase\Mvc\Controller\ActionController
{
    public function __construct(
        protected NotificationRepository $notificationRepository
    ) {}

    /**
     * Get paginated items and paginator for query result
     *
     * @param QueryResult $items
     * @return array
     */
    protected function getPaginatedItems(QueryResult $items): array
    {
        $currentPage = $this->request->hasArgument('currentPageNumber')
            ? (int)$this->request->getArgument('currentPageNumber')
            : 1;

        $itemsPerPage = isset($this->settings['pagination']['itemsPerPage'])? (int)$this->settings['pagination']['itemsPerPage'] : 10;
        $maxNumPages = isset($this->settings['pagination']['maxNumPages'])? (int)$this->settings['pagination']['maxNumPages'] : 5;

        $paginator = new QueryResultPaginator(
            $items,
            $currentPage,
            $itemsPerPage,
        );
        $pagination = new SlidingWindowPagination(
            $paginator,
            $maxNumPages,
        );

        return [
            'items' => $pagination->getPaginator()->getPaginatedItems(),
            'pagination' => $pagination,
            'paginator' => $paginator,
            'currentPageNumber' => $paginator->getCurrentPageNumber(),
        ];
    }
}
