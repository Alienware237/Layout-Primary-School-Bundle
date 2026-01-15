<?php

namespace Pda\SchoolBundle\Primary\LayoutPrimarySchoolBundle\ContaoManager;

use Contao\CoreBundle\ContaoCoreBundle;
use Contao\ManagerPlugin\Bundle\BundlePluginInterface;
use Contao\ManagerPlugin\Bundle\Config\BundleConfig;
use Contao\ManagerPlugin\Bundle\Parser\ParserInterface;
use ContaoThemeManager\Core\ContaoThemeManagerCore;
use Pda\SchoolBundle\Primary\LayoutPrimarySchoolBundle\LayoutPrimarySchoolBundle;
use Oveleon\ContaoThemeCompilerBundle\ContaoThemeCompilerBundle;
//use Pda\CoreBundle\PdaCoreBundle;

use Symfony\Component\DependencyInjection\ContainerBuilder as SymfonyContainerBuilder;
use Symfony\Component\DependencyInjection\Definition;

class Plugin implements BundlePluginInterface
{
    /**
     * {@inheritdoc}
     */
    public function getBundles(ParserInterface $parser): array
    {
        return [
            BundleConfig::create(LayoutPrimarySchoolBundle::class)
                ->setLoadAfter([
                    ContaoCoreBundle::class,
                    ContaoThemeManagerCore::class,
                    ContaoThemeCompilerBundle::class,
                    //PdaCoreBundle::class,
                ])
        ];
    }
}
