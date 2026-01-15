<?php

namespace Pda\SchoolBundle\Primary\LayoutPrimarySchoolBundle\Modules;

use Contao\CoreBundle\Controller\FrontendModule\AbstractFrontendModuleController;
use Contao\CoreBundle\DependencyInjection\Attribute\AsFrontendModule;
use Contao\ModuleModel;
use Contao\Template;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;

#[AsFrontendModule(
    ModulHeader::TYPE,
    category: 'PDA module',
    name: 'Custum module hedear',
    template: 'mod_header'
)]
class ModulHeader extends AbstractFrontendModuleController
{
    public const TYPE = 'Custum module hedear';

    protected function getResponse(Template $template, ModuleModel $model, Request $request): Response
    {
        return $template->getResponse();
    }
}
