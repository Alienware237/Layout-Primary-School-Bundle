<?php

/**
 * PDA Core Bundle for Contao Open Source CMS
 *
 * @author    Kevin Piam <piamkevin3@yahoo.com>
 * @license   Commercial
 * @copyright Copyright (c) 2024, PDA GmbH - Agentur für professionelle Firmen-Websites
 */

namespace Pda\SchoolBundle\Primary\LayoutPrimarySchoolBundle\DependencyInjection;

use Symfony\Component\Config\FileLocator;
use Symfony\Component\DependencyInjection\ContainerBuilder;
use Symfony\Component\DependencyInjection\Extension\Extension;
use Symfony\Component\DependencyInjection\Loader\YamlFileLoader;


class LayoutPrimarySchoolExtension extends Extension {


    public function load(array $mergedConfig, ContainerBuilder $container): void {

        $loader = new YamlFileLoader(
            $container,
            new FileLocator(__DIR__.'/../../config')
        );

        $loader->load('services.yml');
    }
}
