<?php

namespace Pda\SchoolBundle\Primary\LayoutPrimarySchoolBundle\Modules;

use Contao\CoreBundle\Controller\FrontendModule\AbstractFrontendModuleController;
use Contao\CoreBundle\DependencyInjection\Attribute\AsFrontendModule;
use Contao\Template;
use Contao\ModuleModel;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;

#[AsFrontendModule(
    ModulLogo::TYPE,
    category: 'PDA module',
    name: 'Custum module logo',
    template: 'mod_logo'
)]
class ModulLogo extends AbstractFrontendModuleController
{
    public const TYPE = 'Custum module logo';

    protected function getResponse(Template $template, ModuleModel $model, Request $request): Response
    {
        $template->link = '';
        $template->logoText1 = $model->logoText1;
        $template->logoText2 = $model->logoText2;

        return $template->getResponse();
    }
}
