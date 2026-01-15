<?php

namespace Pda\SchoolBundle\Primary\LayoutPrimarySchoolBundle\Modules\Ruebenbogen\FirstCardView;

use Contao\Controller;
use Contao\CoreBundle\Controller\FrontendModule\AbstractFrontendModuleController;
use Contao\CoreBundle\DependencyInjection\Attribute\AsFrontendModule;
use Contao\ModuleModel;
use Contao\Template;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;

#[AsFrontendModule(FirstCardViewListModule::TYPE, category: 'PDA module', name: 'Custom list of the first card view', template: 'first_card_view_list_module')]
class FirstCardViewListModule extends AbstractFrontendModuleController
{
    public const TYPE = 'first_card_view_list_module';
    protected function getResponse(Template $template, ModuleModel $model, Request $request): Response
    {
        $template->headline = $model->headline;
        $template->subheadline = $model->subheadline;

        $modulesHtml = [];
        $moduleIds = unserialize($model->first_card_view_modules);

        foreach ($moduleIds as $id) {
            $modulesHtml[] = Controller::getFrontendModule((int)$id);
        }

        $template->renderedModules = $modulesHtml;

        return $template->getResponse();
    }
}
