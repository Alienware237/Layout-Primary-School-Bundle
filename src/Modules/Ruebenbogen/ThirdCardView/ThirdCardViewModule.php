<?php

namespace Pda\SchoolBundle\Primary\LayoutPrimarySchoolBundle\Modules\Ruebenbogen\ThirdCardView;

use Contao\CoreBundle\Controller\FrontendModule\AbstractFrontendModuleController;
use Contao\CoreBundle\DependencyInjection\Attribute\AsFrontendModule;
use Contao\FilesModel;
use Contao\ModuleModel;
use Contao\PageModel;
use Contao\Template;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;

#[AsFrontendModule(ThirdCardViewModule::TYPE, category: 'PDA module', name: 'Custom third card view', template: 'third_card_view_module')]
class ThirdCardViewModule extends AbstractFrontendModuleController
{
    public const TYPE = 'third_card_view_module';

    protected function getResponse(Template $template, ModuleModel $model, Request $request): Response
    {
        $template->title = $model->headline;
        $template->description = $model->text;
        $template->subTitle = $model->subTitle;
        $template->time = $model->eventTime;
        $template->location = $model->location;

        $fileModel = $model->singleSRC ? FilesModel::findByUuid($model->singleSRC) : null;
        $template->image = $fileModel ? $fileModel->path : '';

        $pageModel = $model->jumpTo ? PageModel::findByPk($model->jumpTo) : null;
        $template->link = $pageModel ? $pageModel->getAbsoluteUrl() : '#';

        $template->delay = $model->delay ?? '0.1s';

        return $template->getResponse();
    }
}