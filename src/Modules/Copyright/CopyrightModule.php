<?php

namespace Pda\SchoolBundle\Primary\LayoutPrimarySchoolBundle\Modules\Copyright;

use Contao\CoreBundle\Controller\FrontendModule\AbstractFrontendModuleController;
use Contao\CoreBundle\DependencyInjection\Attribute\AsFrontendModule;
use Contao\ModuleModel;
use Contao\Template;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;

#[AsFrontendModule(CopyrightModule::TYPE, category: 'PDA module', name: 'Custom copyright module', template: 'mod_copyright')]
class CopyrightModule extends AbstractFrontendModuleController
{
    public const TYPE = 'mod_copyright';

    protected function getResponse(Template $template, ModuleModel $model, Request $request): Response
    {
        $template->copyrightText = $model->copyrightText;
        $template->designerText = $model->designerText;

        return $template->getResponse();
    }
}