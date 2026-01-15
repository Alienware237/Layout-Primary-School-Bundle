<?php

/**
 * PDA Core Bundle for Contao Open Source CMS
 *
 * @author    Kevin Piam <piamkevin3@yahoo.com>
 * @license   Commercial
 * @copyright Copyright (c) 2024, PDA GmbH - Agentur für professionelle Firmen-Websites
 */

use Contao\ArrayUtil;
use Contao\BackendModule;
use Contao\System;
use Pda\SchoolBundle\Primary\LayoutPrimarySchoolBundle\Modules\ModuleMainNav;


//$GLOBALS['FE_MOD']['PDA module']['Custum module topbar']   = ModulTopbar::class;
//$GLOBALS['FE_MOD']['PDA module']['Custum module phonebox'] = ModulPhoneBox::class;
//$GLOBALS['FE_MOD']['PDA module']['Custum module logo']   = ModulLogo::class;
//$GLOBALS['FE_MOD']['PDA module']['Custum module hedear'] = ModulHeader::class;
$GLOBALS['FE_MOD']['PDA module']['Custum navigation menu'] = ModuleMainNav::class;
//$GLOBALS['FE_MOD']['PDA module']['Custom section about me'] = ModuleAboutMe::class;
//$GLOBALS['FE_MOD']['PDA module']['Custom section contact'] = ModuleContact::class;
