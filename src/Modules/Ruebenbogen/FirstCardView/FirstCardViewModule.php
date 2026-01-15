<?php

namespace Pda\SchoolBundle\Primary\LayoutPrimarySchoolBundle\Modules\Ruebenbogen\FirstCardView;

use Contao\CoreBundle\Controller\FrontendModule\AbstractFrontendModuleController;
use Contao\CoreBundle\DependencyInjection\Attribute\AsFrontendModule;
use Contao\FilesModel;
use Contao\ModuleModel;
use Contao\PageModel;
use Contao\Template;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;

#[AsFrontendModule(FirstCardViewModule:: TYPE, category: 'PDA module', name: 'Custom first card view', template: 'first_card_view_module')]
class FirstCardViewModule extends AbstractFrontendModuleController
{
    public const TYPE = 'first_card_view_module';
    protected function getResponse(Template $template, ModuleModel $model, Request $request): Response
    {
        $template->title = $model->headline;
        $template->description = $model->text;

        $fileModel = $model->singleSRC ? FilesModel::findByUuid($model->singleSRC) : null;
        $template->image = $fileModel ? $fileModel->path : '';

        $pageModel = $model->jumpTo ? PageModel::findByPk($model->jumpTo) : null;
        $template->link = $pageModel ? $pageModel->getAbsoluteUrl() : '#';

        $template->delay = $model->delay ?? '0.1s';

        return $template->getResponse();
    }

}
