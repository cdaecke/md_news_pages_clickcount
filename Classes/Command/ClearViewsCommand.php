<?php
declare(strict_types=1);

namespace Mediadreams\MdNewsPagesClickcount\Command;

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

use Symfony\Component\Console\Command\Command;
use Symfony\Component\Console\Input\InputInterface;
use Symfony\Component\Console\Output\OutputInterface;
use Symfony\Component\Console\Style\SymfonyStyle;
use TYPO3\CMS\Core\Database\ConnectionPool;
use TYPO3\CMS\Core\Utility\GeneralUtility;

/**
 * Class ClearViewsCommand
 * call this command in terminal with `vendor/bin/typo3 mdNewsPagesClickcount:clearViewsCommand`
 *
 * @package Mediadreams\MdNewsPagesClickcount\Command
 */
class ClearViewsCommand extends Command
{
    /**
     * Configure the command by defining the name, options and arguments
     */
    protected function configure()
    {
        $this->setHelp('Resets the click counter for all ext:news records.');
    }

    /**
     * Executes the command for showing sys_log entries
     *
     * @param InputInterface $input
     * @param OutputInterface $output
     * @return int error code
     */
    protected function execute(InputInterface $input, OutputInterface $output): int
    {
        $io = new SymfonyStyle($input, $output);
        $io->title($this->getDescription());

        $queryBuilderNews = GeneralUtility::makeInstance(ConnectionPool::class)
            ->getQueryBuilderForTable('tx_news_domain_model_news');

        $queryBuilderNews
            ->update('tx_news_domain_model_news')
            ->set('md_news_pages_clickcount_count', 0)
            ->executeStatement();

        $queryBuilderPages = GeneralUtility::makeInstance(ConnectionPool::class)
            ->getQueryBuilderForTable('pages');

        $queryBuilderPages
            ->update('pages')
            ->set('md_news_pages_clickcount_count', 0)
            ->executeStatement();

        $io->writeln('Click count successfully removed.');
        return Command::SUCCESS;
    }
}
