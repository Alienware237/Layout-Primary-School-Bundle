<?php

namespace Pda\SchoolBundle\Primary\LayoutPrimarySchoolBundle\Modules;

use Contao\CoreBundle\Controller\FrontendModule\AbstractFrontendModuleController;
use Contao\CoreBundle\DependencyInjection\Attribute\AsFrontendModule;
use Contao\Template;
use Contao\ModuleModel;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;

#[AsFrontendModule(
    ModulTopbar::TYPE,
    category: 'PDA module',
    name: 'Custum module topbar',
    template: 'mod_topbar'
)]
class ModulTopbar extends AbstractFrontendModuleController
{
    public const TYPE = 'Custum module topbar';

    protected function getResponse(Template $template, ModuleModel $model, Request $request): Response
    {
        $template->adresse = $model->adresse;

        return $template->getResponse();
    }
}
