<?php

namespace Pda\SchoolBundle\Primary\LayoutPrimarySchoolBundle\Modules;

use Contao\ModuleNavigation;
use Contao\FrontendTemplate;

class ModuleMainNav extends ModuleNavigation
{
    protected $strTemplate = 'nav_main';

    public function generate(): string
    {
        $this->Template = new FrontendTemplate($this->strTemplate);

        $this->compile();

        return $this->Template->parse();
    }

    protected function compile(): void
    {
        $items = $this->getNavigationItems();
        $this->Template->items = $items;
    }

    private function getNavigationItems(): array
    {
        return [
            [
                'href' => '/preview.php/home',
                'link' => 'Home',
                'isActive' => true,
                'subitems' => []
            ],
            [
                'href' => '/preview.php/ueber-mich',
                'link' => 'Über mich',
                'isActive' => false,
                'subitems' => []
            ],
            [
                'href' => '/preview.php/ruebenbogen',
                'link' => 'Rübenbogen',
                'isActive' => false,
                'subitems' => [
                    [
                        'href' => '/preview.php/ruebenbogen#raeumlichkeiten',
                        'link' => 'Räumlichkeiten'
                    ],
                    [
                        'href' => '/preview.php/ruebenbogen#lage',
                        'link' => 'Lage'
                    ],
                    [
                        'href' => '/preview.php/ruebenbogen#tagesablauf-und-aktivitaeten',
                        'link' => 'Tagesablauf und Aktivitäten'
                    ],
                    [
                        'href' => '/preview.php/ruebenbogen#verpflegung',
                        'link' => 'Verpflegung'
                    ]
                ]
            ],
            [
                'href' => '/preview.php/kontakt',
                'link' => 'Kontakt',
                'isActive' => false,
                'subitems' => []
            ]
        ];
    }
}
