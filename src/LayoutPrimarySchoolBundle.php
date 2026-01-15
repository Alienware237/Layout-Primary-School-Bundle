<?php

declare(strict_types=1);

/**
 * PDA Core Bundle for Contao Open Source CMS
 *
 * @author    Kevin Piam <piamkevin3@yahoo.com>
 * @license   Commercial
 * @copyright Copyright (c) 2024, PDA. GmbH - Agentur für professionelle Firmen-Websites
 */

namespace Pda\SchoolBundle\Primary\LayoutPrimarySchoolBundle;

use Symfony\Component\HttpKernel\Bundle\Bundle;

class LayoutPrimarySchoolBundle extends Bundle {


    public function getPath(): string {

        return \dirname(__DIR__);
    }
}
