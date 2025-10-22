<?php

declare(strict_types = 1);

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

class Page extends \TYPO3\CMS\Extbase\DomainObject\AbstractEntity
{
    protected string $title = '';
    protected string $subtitle = '';
    protected string $abstract = '';
    protected string $description = '';
    protected int $doktype = 0;
    protected \DateTime $crdate;
    protected int $mdNewsPagesClickcountCount = 0;

    public function getTitle(): string
    {
        return $this->title;
    }

    public function setTitle(string $title): void
    {
        $this->title = $title;
    }

    public function getSubtitle(): string
    {
        return $this->subtitle;
    }

    public function setSubtitle(string $subtitle): void
    {
        $this->subtitle = $subtitle;
    }

    public function getAbstract(): string
    {
        return $this->abstract;
    }

    public function setAbstract(string $abstract): void
    {
        $this->abstract = $abstract;
    }

    public function getDescription(): string
    {
        return $this->description;
    }

    public function setDescription(string $description): void
    {
        $this->description = $description;
    }

    public function getDoktype(): int
    {
        return $this->doktype;
    }

    public function setDoktype(int $doktype): void
    {
        $this->doktype = $doktype;
    }

    public function getCrdate(): \DateTime
    {
        return $this->crdate;
    }

    public function setCrdate(\DateTime $crdate): void
    {
        $this->crdate = $crdate;
    }

    public function getMdNewsPagesClickcountCount(): int
    {
        return $this->mdNewsPagesClickcountCount;
    }

    public function setMdNewsPagesClickcountCount(int $mdNewsPagesClickcountCount): void
    {
        $this->mdNewsPagesClickcountCount = $mdNewsPagesClickcountCount;
    }
}
