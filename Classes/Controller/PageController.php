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

use Mediadreams\MdNewsPagesClickcount\Domain\Repository\PageRepository;
use Psr\Http\Message\ResponseInterface;

class PageController extends AbstractController
{
    public function __construct(
        protected PageRepository $pageRepository
    ) {
    }

    /**
     * Displays a list of pages sorted by clicks
     */
    public function listAction(): ResponseInterface
    {
        $pages = $this->pageRepository->findByDoktype(explode(',', $this->settings['doktype']));
        $paginatedData = $this->getPaginatedItems($pages);
        $this->view->assignMultiple($paginatedData);

        return $this->htmlResponse();
    }
}
