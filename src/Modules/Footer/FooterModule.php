<?php

namespace Pda\SchoolBundle\Primary\LayoutPrimarySchoolBundle\Modules\Footer;

use Contao\CoreBundle\Controller\FrontendModule\AbstractFrontendModuleController;
use Contao\CoreBundle\DependencyInjection\Attribute\AsFrontendModule;
use Contao\ModuleModel;
use Contao\Template;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;

#[AsFrontendModule(FooterModule::TYPE, category: 'PDA module', name: 'Custom footer module', template: 'mod_footer')]
class FooterModule extends AbstractFrontendModuleController
{
    public const TYPE = 'mod_footer';

    protected function getResponse(Template $template, ModuleModel $model, Request $request): Response
    {
        $template->footerTitle1 = $model->footerTitle1;
        $template->footerTitle2 = $model->footerTitle2;
        $template->footerText = $model->footerText;
        $template->newsletterTitle = $model->newsletterTitle;
        $template->openingHours = $model->openingHours;
        $template->address = $model->address;
        $template->phone = $model->phone;
        $template->email = $model->email;
        $template->serviceHours = $model->serviceHours;
        $template->facebook = $model->facebook;
        $template->twitter = $model->twitter;
        $template->instagram = $model->instagram;
        $template->linkedin = $model->linkedin;
        $template->gallery = unserialize($model->gallery);

        return $template->getResponse();
    }
}
