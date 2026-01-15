<?php

namespace Pda\SchoolBundle\Primary\LayoutPrimarySchoolBundle\Modules\Ruebenbogen\SecondCardView;

use Contao\CoreBundle\Controller\FrontendModule\AbstractFrontendModuleController;
use Contao\CoreBundle\DependencyInjection\Attribute\AsFrontendModule;
use Contao\FilesModel;
use Contao\ModuleModel;
use Contao\Template;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;

#[AsFrontendModule(SecondCardViewModule::TYPE, category: 'PDA module', name: 'Custom second card view', template: 'second_card_view_module')]
class SecondCardViewModule extends AbstractFrontendModuleController
{
    public const TYPE = 'second_card_view_module';

    protected function getResponse(Template $template, ModuleModel $model, Request $request): Response
    {
        $template->title = $model->headline;
        $template->description = $model->text;

        $fileModel = $model->singleSRC ? FilesModel::findByUuid($model->singleSRC) : null;
        $template->image = $fileModel ? $fileModel->path : '';

        $template->info1 = $model->info1;
        $template->info2 = $model->info2;
        $template->info3 = $model->info3;
        $template->delay = $model->delay ?? '0.1s';

        return $template->getResponse();
    }
}
