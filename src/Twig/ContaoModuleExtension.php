<?php

namespace Pda\SchoolBundle\Primary\LayoutPrimarySchoolBundle\Twig;

use Contao\FrontendTemplate;
use Contao\ModuleModel;
use Contao\Module;
use Twig\Extension\AbstractExtension;
use Twig\TwigFunction;

class ContaoModuleExtension extends AbstractExtension
{
    public function getFunctions(): array
    {
        return [
            new TwigFunction('insert_module', [$this, 'insertModule'], ['is_safe' => ['html']]),
        ];
    }

    public function insertModule(string $moduleName): string
    {
        $model = ModuleModel::findByType($moduleName);

        if (!$model) {
            return '';
        }

// Use the Contao module registry to get the module class
        $moduleClass = $GLOBALS['FE_MOD']['PDA module'][$model->type];

        if (!class_exists($moduleClass)) {
            return '';
        }

        $frontendModule = new $moduleClass($model);

        return $frontendModule->generate();
    }
}