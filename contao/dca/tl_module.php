<?php

// contao/dca/tl_module.php (partiel)

use Contao\ModuleModel;
use Contao\Backend;
use Pda\SchoolBundle\Primary\LayoutPrimarySchoolBundle\Modules\ContactFormModule;
use Pda\SchoolBundle\Primary\LayoutPrimarySchoolBundle\Modules\ModulHeader;
use Pda\SchoolBundle\Primary\LayoutPrimarySchoolBundle\Modules\ModulLogo;
use Pda\SchoolBundle\Primary\LayoutPrimarySchoolBundle\Modules\ModulPhoneBox;
use Pda\SchoolBundle\Primary\LayoutPrimarySchoolBundle\Modules\ModulTopbar;
use Pda\SchoolBundle\Primary\LayoutPrimarySchoolBundle\Modules\Ruebenbogen\FirstCardView\FirstCardViewModule;
use Pda\SchoolBundle\Primary\LayoutPrimarySchoolBundle\Modules\Ruebenbogen\FirstCardView\FirstCardViewListModule;
use Pda\SchoolBundle\Primary\LayoutPrimarySchoolBundle\Modules\Ruebenbogen\SecondCardView\SecondCardViewModule;
use Pda\SchoolBundle\Primary\LayoutPrimarySchoolBundle\Modules\Ruebenbogen\SecondCardView\SecondCardViewListModule;
use Pda\SchoolBundle\Primary\LayoutPrimarySchoolBundle\Modules\Ruebenbogen\ThirdCardView\ThirdCardViewModule;
use Pda\SchoolBundle\Primary\LayoutPrimarySchoolBundle\Modules\Ruebenbogen\ThirdCardView\ThirdCardViewListModule;
use Pda\SchoolBundle\Primary\LayoutPrimarySchoolBundle\Modules\Footer\FooterModule;
use Pda\SchoolBundle\Primary\LayoutPrimarySchoolBundle\Modules\Copyright\CopyrightModule;
use Pda\SchoolBundle\Primary\LayoutPrimarySchoolBundle\Modules\AboutMeModule;



$GLOBALS['TL_DCA']['tl_module']['palettes'][ContactFormModule::TYPE] =
    '{title_legend},name,type;' .
    '{contact_legend},title,description,address,email,phone;' .
    '{notification_legend},ncNotification';
$GLOBALS['TL_DCA']['tl_module']['palettes'][ModulHeader::TYPE] = '{title_legend},name,type';
$GLOBALS['TL_DCA']['tl_module']['palettes'][ModulLogo::TYPE] = '{title_legend},name,type,{content_legend},logoText1,logoText2';
$GLOBALS['TL_DCA']['tl_module']['palettes'][ModulPhoneBox::TYPE] = '{title_legend},name,headline,type;{content_legend},phone';
$GLOBALS['TL_DCA']['tl_module']['palettes'][ModulTopbar::TYPE] = '{title_legend},name,type;{content_legend},adresse';
$GLOBALS['TL_DCA']['tl_module']['palettes'][FirstCardViewModule::TYPE] = '{title_legend},name,headline,type;{content_legend},text,singleSRC,jumpTo,delay';
$GLOBALS['TL_DCA']['tl_module']['palettes'][SecondCardViewModule::TYPE] = '{title_legend},name,headline,type;{content_legend},text,singleSRC,info1,info2,info3,delay';
$GLOBALS['TL_DCA']['tl_module']['palettes'][ThirdCardViewModule::TYPE] = '{title_legend},name,headline,type;{content_legend},text,singleSRC,jumpTo,subTitle,eventTime,location,delay';
$GLOBALS['TL_DCA']['tl_module']['palettes'][FirstCardViewListModule::TYPE] = '{title_legend},name,headline,subheadline,type;{config_legend},first_card_view_modules';
$GLOBALS['TL_DCA']['tl_module']['palettes'][SecondCardViewListModule::TYPE] = '{title_legend},name,headline,subheadline,type;{config_legend},second_card_view_modules';
$GLOBALS['TL_DCA']['tl_module']['palettes'][ThirdCardViewListModule::TYPE]  = '{title_legend},name,headline,subheadline,type;{config_legend},third_card_view_modules';
$GLOBALS['TL_DCA']['tl_module']['palettes'][FooterModule::TYPE] =
    '{title_legend},name,type;{footer_legend},footerTitle1,footerTitle2,footerText,newsletterTitle,openingHours,address,phone,email,serviceHours,facebook,twitter,instagram,linkedin,gallery';
$GLOBALS['TL_DCA']['tl_module']['palettes'][CopyrightModule::TYPE] =
    '{title_legend},name,type;{content_legend},copyrightText,designerText';
$GLOBALS['TL_DCA']['tl_module']['palettes'][AboutMeModule::TYPE] =
    '{title_legend},name,type;' .
    '{content_legend},aboutTitle,aboutHeadline,aboutText,aboutItemsLeft,aboutItemsRight,aboutButtonLabel,aboutVideoUrl';


$GLOBALS['TL_DCA']['tl_module']['fields']['headline'] = [
    'label' => &$GLOBALS['TL_LANG']['tl_module']['headline'],
    'inputType' => 'text',
    'eval' => ['maxlength'=>255, 'tl_class'=>'w50'],
    'sql' => "varchar(255) NOT NULL default ''"
];

$GLOBALS['TL_DCA']['tl_module']['fields']['subheadline'] = [
    'label' => &$GLOBALS['TL_LANG']['tl_module']['subheadline'],
    'inputType' => 'text',
    'eval' => ['maxlength'=>255, 'tl_class'=>'w50'],
    'sql' => "varchar(255) NOT NULL default ''"
];

$GLOBALS['TL_DCA']['tl_module']['fields']['text'] = [
    'label' => &$GLOBALS['TL_LANG']['tl_module']['text'],
    'inputType' => 'textarea',
    'eval' => ['rte'=>'tinyMCE', 'tl_class'=>'clr'],
    'sql' => "text NULL"
];

$GLOBALS['TL_DCA']['tl_module']['fields']['phone'] = [
    'label' => &$GLOBALS['TL_LANG']['tl_module']['phone'],
    'inputType' => 'text',
    'eval' => ['maxlength'=>255, 'tl_class'=>'w50'],
    'sql' => "varchar(255) NOT NULL default ''"
];

$GLOBALS['TL_DCA']['tl_module']['fields']['adresse'] = [
    'label' => &$GLOBALS['TL_LANG']['tl_module']['adresse'],
    'inputType' => 'text',
    'eval' => ['maxlength'=>255, 'tl_class'=>'w50'],
    'sql' => "varchar(255) NOT NULL default ''"
];

$GLOBALS['TL_DCA']['tl_module']['fields']['logoText1'] = [
    'label' => &$GLOBALS['TL_LANG']['tl_module']['logoText1'],
    'inputType' => 'text',
    'eval' => ['maxlength'=>255, 'tl_class'=>'w50'],
    'sql' => "varchar(255) NOT NULL default ''"
];

$GLOBALS['TL_DCA']['tl_module']['fields']['logoText2'] = [
    'label' => &$GLOBALS['TL_LANG']['tl_module']['logoText2'],
    'inputType' => 'text',
    'eval' => ['maxlength'=>255, 'tl_class'=>'w50'],
    'sql' => "varchar(255) NOT NULL default ''"
];

$GLOBALS['TL_DCA']['tl_module']['fields']['singleSRC'] = [
    'label' => &$GLOBALS['TL_LANG']['tl_module']['singleSRC'],
    'inputType' => 'fileTree',
    'eval' => ['filesOnly'=>true, 'fieldType'=>'radio', 'extensions'=>'jpg,jpeg,png,svg','tl_class'=>'clr'],
    'sql' => "binary(16) NULL"
];

$GLOBALS['TL_DCA']['tl_module']['fields']['jumpTo'] = [
    'label' => &$GLOBALS['TL_LANG']['tl_module']['jumpTo'],
    'inputType' => 'pageTree',
    'eval' => ['fieldType'=>'radio'],
    'sql' => "int(10) unsigned NOT NULL default '0'"
];

$GLOBALS['TL_DCA']['tl_module']['fields']['delay'] = [
    'label' => &$GLOBALS['TL_LANG']['tl_module']['delay'],
    'inputType' => 'text',
    'eval' => ['maxlength'=>10, 'tl_class'=>'w50'],
    'sql' => "varchar(10) NOT NULL default ''"
];

$GLOBALS['TL_DCA']['tl_module']['fields']['info1'] = [
    'label' => &$GLOBALS['TL_LANG']['tl_module']['info1'],
    'inputType' => 'text',
    'eval' => ['maxlength'=>255, 'tl_class'=>'w50'],
    'sql' => "varchar(255) NOT NULL default ''"
];

$GLOBALS['TL_DCA']['tl_module']['fields']['info2'] = [
    'label' => &$GLOBALS['TL_LANG']['tl_module']['info2'],
    'inputType' => 'text',
    'eval' => ['maxlength'=>255, 'tl_class'=>'w50'],
    'sql' => "varchar(255) NOT NULL default ''"
];

$GLOBALS['TL_DCA']['tl_module']['fields']['info3'] = [
    'label' => &$GLOBALS['TL_LANG']['tl_module']['info3'],
    'inputType' => 'text',
    'eval' => ['maxlength'=>255, 'tl_class'=>'w50'],
    'sql' => "varchar(255) NOT NULL default ''"
];

$GLOBALS['TL_DCA']['tl_module']['fields']['subTitle'] = [
    'label' => &$GLOBALS['TL_LANG']['tl_module']['subTitle'],
    'inputType' => 'text',
    'eval' => ['maxlength'=>255, 'tl_class'=>'w50'],
    'sql' => "varchar(255) NOT NULL default ''"
];

$GLOBALS['TL_DCA']['tl_module']['fields']['eventTime'] = [
    'label' => &$GLOBALS['TL_LANG']['tl_module']['eventTime'],
    'inputType' => 'text',
    'eval' => ['maxlength'=>255, 'tl_class'=>'w50'],
    'sql' => "varchar(255) NOT NULL default ''"
];

$GLOBALS['TL_DCA']['tl_module']['fields']['location'] = [
    'label' => &$GLOBALS['TL_LANG']['tl_module']['location'],
    'inputType' => 'text',
    'eval' => ['maxlength'=>255, 'tl_class'=>'w50'],
    'sql' => "varchar(255) NOT NULL default ''"
];



$GLOBALS['TL_DCA']['tl_module']['fields']['first_card_view_modules'] = [
    'label' => &$GLOBALS['TL_LANG']['tl_module']['first_card_view_modules'],
    'inputType' => 'checkboxWizard',
    'options_callback' => function () {
        $modules = ModuleModel::findByType('first_card_view_module');
        $options = [];

        if ($modules !== null) {
            foreach ($modules as $module) {
                $options[$module->id] = $module->name;
            }
        }

        return $options;
    },
    'eval' => ['multiple'=>true, 'tl_class'=>'clr'],
    'sql' => "blob NULL"
];

$GLOBALS['TL_DCA']['tl_module']['fields']['second_card_view_modules'] = [
    'label' => &$GLOBALS['TL_LANG']['tl_module']['second_card_view_modules'],
    'inputType' => 'checkboxWizard',
    'options_callback' => function () {
        $modules = ModuleModel::findByType('second_card_view_module');
        $options = [];

        if ($modules !== null) {
            foreach ($modules as $module) {
                $options[$module->id] = $module->name;
            }
        }

        return $options;
    },
    'eval' => ['multiple'=>true, 'tl_class'=>'clr'],
    'sql' => "blob NULL"
];

$GLOBALS['TL_DCA']['tl_module']['fields']['third_card_view_modules'] = [
    'label' => &$GLOBALS['TL_LANG']['tl_module']['third_card_view_modules'],
    'inputType' => 'checkboxWizard',
    'options_callback' => function () {
        $modules = ModuleModel::findByType('third_card_view_module');
        $options = [];

        if ($modules !== null) {
            foreach ($modules as $module) {
                $options[$module->id] = $module->name;
            }
        }

        return $options;
    },
    'eval' => ['multiple'=>true, 'tl_class'=>'clr'],
    'sql' => "blob NULL"
];





// ======== Footer =========

$GLOBALS['TL_DCA']['tl_module']['fields']['footerTitle1'] = [
    'label' => &$GLOBALS['TL_LANG']['tl_module']['footerTitle1'],
    'inputType' => 'text',
    'eval' => ['maxlength' => 255, 'tl_class' => 'w50'],
    'sql' => "varchar(255) NOT NULL default ''"
];

$GLOBALS['TL_DCA']['tl_module']['fields']['footerTitle2'] = [
    'label' => &$GLOBALS['TL_LANG']['tl_module']['footerTitle2'],
    'inputType' => 'text',
    'eval' => ['maxlength' => 255, 'tl_class' => 'w50'],
    'sql' => "varchar(255) NOT NULL default ''"
];

$GLOBALS['TL_DCA']['tl_module']['fields']['footerText'] = [
    'label' => &$GLOBALS['TL_LANG']['tl_module']['footerText'],
    'inputType' => 'textarea',
    'eval' => ['rte' => 'tinyMCE', 'tl_class' => 'clr'],
    'sql' => "text NULL"
];

$GLOBALS['TL_DCA']['tl_module']['fields']['newsletterTitle'] = [
    'label' => &$GLOBALS['TL_LANG']['tl_module']['newsletterTitle'],
    'inputType' => 'text',
    'eval' => ['maxlength' => 255, 'tl_class' => 'w50'],
    'sql' => "varchar(255) NOT NULL default ''"
];

$GLOBALS['TL_DCA']['tl_module']['fields']['openingHours'] = [
    'label' => &$GLOBALS['TL_LANG']['tl_module']['openingHours'],
    'inputType' => 'textarea',
    'eval' => ['rte' => 'tinyMCE', 'tl_class' => 'clr'],
    'sql' => "text NULL"
];

$GLOBALS['TL_DCA']['tl_module']['fields']['address'] = [
    'label' => &$GLOBALS['TL_LANG']['tl_module']['address'],
    'inputType' => 'text',
    'eval' => ['maxlength' => 255, 'tl_class' => 'w50'],
    'sql' => "varchar(255) NOT NULL default ''"
];

$GLOBALS['TL_DCA']['tl_module']['fields']['email'] = [
    'label' => &$GLOBALS['TL_LANG']['tl_module']['email'],
    'inputType' => 'text',
    'eval' => ['rgxp' => 'email', 'tl_class' => 'w50'],
    'sql' => "varchar(255) NOT NULL default ''"
];

$GLOBALS['TL_DCA']['tl_module']['fields']['serviceHours'] = [
    'label' => &$GLOBALS['TL_LANG']['tl_module']['serviceHours'],
    'inputType' => 'text',
    'eval' => ['maxlength' => 255, 'tl_class' => 'w50'],
    'sql' => "varchar(255) NOT NULL default ''"
];

$GLOBALS['TL_DCA']['tl_module']['fields']['facebook'] = [
    'label' => &$GLOBALS['TL_LANG']['tl_module']['facebook'],
    'inputType' => 'text',
    'eval' => ['rgxp' => 'url', 'tl_class' => 'w50'],
    'sql' => "varchar(255) NOT NULL default ''"
];

$GLOBALS['TL_DCA']['tl_module']['fields']['twitter'] = [
    'label' => &$GLOBALS['TL_LANG']['tl_module']['twitter'],
    'inputType' => 'text',
    'eval' => ['rgxp' => 'url', 'tl_class' => 'w50'],
    'sql' => "varchar(255) NOT NULL default ''"
];

$GLOBALS['TL_DCA']['tl_module']['fields']['instagram'] = [
    'label' => &$GLOBALS['TL_LANG']['tl_module']['instagram'],
    'inputType' => 'text',
    'eval' => ['rgxp' => 'url', 'tl_class' => 'w50'],
    'sql' => "varchar(255) NOT NULL default ''"
];

$GLOBALS['TL_DCA']['tl_module']['fields']['linkedin'] = [
    'label' => &$GLOBALS['TL_LANG']['tl_module']['linkedin'],
    'inputType' => 'text',
    'eval' => ['rgxp' => 'url', 'tl_class' => 'w50'],
    'sql' => "varchar(255) NOT NULL default ''"
];

$GLOBALS['TL_DCA']['tl_module']['fields']['gallery'] = [
    'label' => &$GLOBALS['TL_LANG']['tl_module']['gallery'],
    'inputType' => 'fileTree',
    'eval' => ['multiple' => true, 'fieldType' => 'checkbox', 'filesOnly' => true, 'extensions' => 'jpg,jpeg,png,svg', 'tl_class' => 'clr'],
    'sql' => "blob NULL"
];


// ============= Copyright ===============
$GLOBALS['TL_DCA']['tl_module']['fields']['copyrightText'] = [
    'label' => &$GLOBALS['TL_LANG']['tl_module']['copyrightText'],
    'inputType' => 'textarea',
    'eval' => ['rte'=>'tinyMCE', 'tl_class'=>'clr'],
    'sql' => "text NULL"
];

$GLOBALS['TL_DCA']['tl_module']['fields']['designerText'] = [
    'label' => &$GLOBALS['TL_LANG']['tl_module']['designerText'],
    'inputType' => 'textarea',
    'eval' => ['rte'=>'tinyMCE', 'tl_class'=>'clr'],
    'sql' => "text NULL"
];


// ============ About me Module ==============
$GLOBALS['TL_DCA']['tl_module']['fields']['aboutTitle'] = [
    'label' => &$GLOBALS['TL_LANG']['tl_module']['aboutTitle'],
    'inputType' => 'text',
    'eval' => ['maxlength'=>255, 'tl_class'=>'w50'],
    'sql' => "varchar(255) NOT NULL default ''"
];

$GLOBALS['TL_DCA']['tl_module']['fields']['aboutHeadline'] = [
    'label' => &$GLOBALS['TL_LANG']['tl_module']['aboutHeadline'],
    'inputType' => 'text',
    'eval' => ['maxlength'=>255, 'tl_class'=>'w50'],
    'sql' => "varchar(255) NOT NULL default ''"
];

$GLOBALS['TL_DCA']['tl_module']['fields']['aboutText'] = [
    'label' => &$GLOBALS['TL_LANG']['tl_module']['aboutText'],
    'inputType' => 'textarea',
    'eval' => ['rte'=>'tinyMCE', 'tl_class'=>'clr'],
    'sql' => "text NULL"
];

$GLOBALS['TL_DCA']['tl_module']['fields']['aboutItemsLeft'] = [
    'label' => &$GLOBALS['TL_LANG']['tl_module']['aboutItemsLeft'],
    'inputType' => 'listWizard',
    'eval' => ['tl_class'=>'clr'],
    'sql' => "blob NULL"
];

$GLOBALS['TL_DCA']['tl_module']['fields']['aboutItemsRight'] = [
    'label' => &$GLOBALS['TL_LANG']['tl_module']['aboutItemsRight'],
    'inputType' => 'listWizard',
    'eval' => ['tl_class'=>'clr'],
    'sql' => "blob NULL"
];

$GLOBALS['TL_DCA']['tl_module']['fields']['aboutButtonLabel'] = [
    'label' => &$GLOBALS['TL_LANG']['tl_module']['aboutButtonLabel'],
    'inputType' => 'text',
    'eval' => ['maxlength'=>255, 'tl_class'=>'w50'],
    'sql' => "varchar(255) NOT NULL default ''"
];

$GLOBALS['TL_DCA']['tl_module']['fields']['aboutVideoUrl'] = [
    'label' => &$GLOBALS['TL_LANG']['tl_module']['aboutVideoUrl'],
    'inputType' => 'text',
    'eval' => ['rgxp'=>'url', 'tl_class'=>'w50'],
    'sql' => "varchar(255) NOT NULL default ''"
];



// ============ Contact ==============
$GLOBALS['TL_DCA']['tl_module']['fields']['title'] = [
    'label' => &$GLOBALS['TL_LANG']['tl_module']['title'],
    'inputType' => 'text',
    'eval' => ['maxlength'=>255, 'tl_class'=>'w50'],
    'sql' => "varchar(255) NOT NULL default ''"
];

$GLOBALS['TL_DCA']['tl_module']['fields']['description'] = [
    'label' => &$GLOBALS['TL_LANG']['tl_module']['description'],
    'inputType' => 'textarea',
    'eval' => ['rte'=>'tinyMCE', 'tl_class'=>'clr'],
    'sql' => "text NULL"
];

$GLOBALS['TL_DCA']['tl_module']['fields']['ncNotification'] = [
    'label' => &$GLOBALS['TL_LANG']['tl_module']['ncNotification'],
    'inputType' => 'select',
    'foreignKey' => 'tl_nc_notification.title',
    'eval' => ['mandatory'=>true, 'chosen'=>true, 'tl_class'=>'w50'],
    'sql' => "int(10) unsigned NOT NULL default '0'"
];


