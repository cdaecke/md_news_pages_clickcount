<?php

declare(strict_types=1);

namespace Mediadreams\MdNewsPagesClickcount\ViewHelpers;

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

use Psr\Http\Message\ServerRequestInterface;
use TYPO3\CMS\Core\Information\Typo3Version;
use TYPO3Fluid\Fluid\Core\ViewHelper\AbstractViewHelper;

final class GetCountImgViewHelper extends AbstractViewHelper
{
    protected $escapeOutput = false;

    public function initializeArguments(): void
    {
        $this->registerArgument('recordUid', 'int', 'The uid of the record record', true);
        $this->registerArgument('recordType', 'string', 'The type of the record. Can be `news` or `pages`.', true);
    }

    public function render(): string
    {
        $request = $this->getRequest();
        if (!$request instanceof ServerRequestInterface) {
            return '';
        }

        $siteUrl = $request->getAttribute('normalizedParams')->getSiteUrl();

        return sprintf(
            '<img src="%smd-%s-img-%s.gif" alt="" width="1" height="1" aria-hidden="true" />',
            $siteUrl,
            $this->arguments['recordType'],
            $this->arguments['recordUid']
        );
    }

    private function getRequest(): ?ServerRequestInterface
    {
        if ((new (Typo3Version::class))->getMajorVersion() <= 12) {
            // Todo: remove on dropping TYPO3 v12 support
            return $this->renderingContext->getRequest();
        }
        if ($this->renderingContext->hasAttribute(ServerRequestInterface::class)) {
            return $this->renderingContext->getAttribute(ServerRequestInterface::class);
        }
        return null;
    }
}
