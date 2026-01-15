<?php

namespace Pda\SchoolBundle\Primary\LayoutPrimarySchoolBundle\Modules;

use Contao\CoreBundle\Controller\FrontendModule\AbstractFrontendModuleController;
use Contao\CoreBundle\DependencyInjection\Attribute\AsFrontendModule;
use Contao\ModuleModel;
use Contao\Template;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;

#[AsFrontendModule(AboutMeModule::TYPE, category: 'PDA module', name: 'Custom about me module', template: 'mod_about_me')]
class AboutMeModule extends AbstractFrontendModuleController
{
    public const TYPE = 'mod_about_me';

    protected function getResponse(Template $template, ModuleModel $model, Request $request): Response
    {
        $template->aboutTitle = $model->aboutTitle;
        $template->aboutHeadline = $model->aboutHeadline;
        $template->aboutText = $model->aboutText;
        $template->aboutItemsLeft = unserialize($model->aboutItemsLeft);
        $template->aboutItemsRight = unserialize($model->aboutItemsRight);
        $template->aboutButtonLabel = $model->aboutButtonLabel;
        $template->aboutVideoUrl = $model->aboutVideoUrl;

        return $template->getResponse();
    }
}