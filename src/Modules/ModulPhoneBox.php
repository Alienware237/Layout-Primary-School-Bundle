<?php

namespace Pda\SchoolBundle\Primary\LayoutPrimarySchoolBundle\Modules;

use Contao\CoreBundle\Controller\FrontendModule\AbstractFrontendModuleController;
use Contao\CoreBundle\DependencyInjection\Attribute\AsFrontendModule;
use Contao\Template;
use Contao\ModuleModel;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;

#[AsFrontendModule(
    ModulPhoneBox::TYPE,
    category: 'PDA module',
    name: 'Custum module phonebox',
    template: 'mod_phonebox'
)]
class ModulPhoneBox extends AbstractFrontendModuleController
{
    public const TYPE = 'Custum module phonebox';

    protected function getResponse(Template $template, ModuleModel $model, Request $request): Response
    {
        $template->headline = $model->headline;
        $template->phone = $model->phone;

        return $template->getResponse();
    }
}
