<?php
// contao/languages/en/modules.php
use Pda\SchoolBundle\Primary\LayoutPrimarySchoolBundle\Modules\Ruebenbogen\FirstCardView\FirstCardViewModule;
use Pda\SchoolBundle\Primary\LayoutPrimarySchoolBundle\Modules\Ruebenbogen\FirstCardView\FirstCardViewListModule;
use Pda\SchoolBundle\Primary\LayoutPrimarySchoolBundle\Modules\Ruebenbogen\SecondCardView\SecondCardViewListModule;
use Pda\SchoolBundle\Primary\LayoutPrimarySchoolBundle\Modules\Ruebenbogen\SecondCardView\SecondCardViewModule;
use Pda\SchoolBundle\Primary\LayoutPrimarySchoolBundle\Modules\Ruebenbogen\ThirdCardView\ThirdCardViewModule;
use Pda\SchoolBundle\Primary\LayoutPrimarySchoolBundle\Modules\Ruebenbogen\ThirdCardView\ThirdCardViewListModule;
use Pda\SchoolBundle\Primary\LayoutPrimarySchoolBundle\Modules\Footer\FooterModule;
use Pda\SchoolBundle\Primary\LayoutPrimarySchoolBundle\Modules\Copyright\CopyrightModule;
use Pda\SchoolBundle\Primary\LayoutPrimarySchoolBundle\Modules\AboutMeModule;
use Pda\SchoolBundle\Primary\LayoutPrimarySchoolBundle\Modules\ContactFormModule;




$GLOBALS['TL_LANG']['FMD'][FirstCardViewModule::TYPE] = [
    'Custom first card view',
    'A front end module for the first Card view.',
];
$GLOBALS['TL_LANG']['FMD'][FirstCardViewListModule::TYPE] = [
    'Custom list of the first card view',
    'A front end module for The List of first card view.',
];


$GLOBALS['TL_LANG']['FMD'][SecondCardViewModule::TYPE] = [
    'Custom second card view',
    'A front end module for the Second Card view.',
];
$GLOBALS['TL_LANG']['FMD'][SecondCardViewListModule::TYPE] = [
    'Custom list of the Second card view',
    'A front end module for The List of second card view.',
];


$GLOBALS['TL_LANG']['FMD'][ThirdCardViewModule::TYPE] = [
    'Custom third card view',
    'A front end module for the third card view.',
];
$GLOBALS['TL_LANG']['FMD'][ThirdCardViewListModule::TYPE] = [
    'Custom list of the third card view',
    'A front end module listing multiple third card views.',
];


$GLOBALS['TL_LANG']['FMD'][FooterModule::TYPE] = [
    'Footer',
    'Custom front end footer module with newsletter, contact and gallery.',
];
$GLOBALS['TL_LANG']['FMD'][CopyrightModule::TYPE] = [
    'Copyright',
    'A front end module displaying copyright and design attribution.',
];
$GLOBALS['TL_LANG']['FMD'][AboutMeModule::TYPE] = [
    'About Me',
    'A front end module with biography text, video and feature highlights.',
];
$GLOBALS['TL_LANG']['FMD'][ContactFormModule::TYPE] = [
    'Contact form',
    'A custom contact form module using Notification Center.',
];



$GLOBALS['TL_LANG']['tl_module']['phone'] = ['Phone number', 'Enter the phone number.'];
$GLOBALS['TL_LANG']['tl_module']['adresse'] = ['Address', 'Enter the address to display in the topbar.'];
$GLOBALS['TL_LANG']['tl_module']['logoText1'] = ['Logo text 1', 'First part of the Text logo.'];
$GLOBALS['TL_LANG']['tl_module']['logoText2'] = ['Logo text 2', 'Second part of the Text logo.'];

$GLOBALS['TL_LANG']['tl_module']['info1'] = ['First info', 'First info text shown below the card'];
$GLOBALS['TL_LANG']['tl_module']['info2'] = ['Second info', 'Second info text shown below the card'];
$GLOBALS['TL_LANG']['tl_module']['info3'] = ['Third info', 'Third info text shown below the card'];

$GLOBALS['TL_LANG']['tl_module']['info1'] = ['Erste Info', 'Erster Informationstext unterhalb der Karte'];
$GLOBALS['TL_LANG']['tl_module']['info2'] = ['Zweite Info', 'Zweiter Informationstext unterhalb der Karte'];
$GLOBALS['TL_LANG']['tl_module']['info3'] = ['Dritte Info', 'Dritter Informationstext unterhalb der Karte'];



$GLOBALS['TL_LANG']['tl_module']['third_card_view_modules'] = ['Modules', 'Select third card view modules to show.'];
$GLOBALS['TL_LANG']['tl_module']['second_card_view_modules'] = ['Modules', 'Select second card view modules to show.'];
$GLOBALS['TL_LANG']['tl_module']['first_card_view_modules'] = ['Modules', 'Select first card view modules to show.'];


$GLOBALS['TL_LANG']['tl_module']['third_card_view_modules'] = ['Modules', 'Select third card view modules to show.'];
$GLOBALS['TL_LANG']['tl_module']['subTitle'] = ['Module subtitle', 'The badge title displayed above the card title.'];
$GLOBALS['TL_LANG']['tl_module']['eventTime'] = ['Event time', 'Enter the time span (e.g., 10:00am - 12:00pm).'];
$GLOBALS['TL_LANG']['tl_module']['location'] = ['Location', 'Enter the location name.'];


// =========Footer ==========
$GLOBALS['TL_LANG']['tl_module']['footerTitle1'] = ['Footer title left', 'Enter the first part of the footer title.'];
$GLOBALS['TL_LANG']['tl_module']['footerTitle2'] = ['Footer title right', 'Enter the second part of the footer title.'];
$GLOBALS['TL_LANG']['tl_module']['footerText'] = ['Footer text', 'Enter the main descriptive text for the footer.'];
$GLOBALS['TL_LANG']['tl_module']['newsletterTitle'] = ['Newsletter title', 'Enter the title for the newsletter section.'];
$GLOBALS['TL_LANG']['tl_module']['openingHours'] = ['Opening hours', 'Enter the weekly opening hours.'];
$GLOBALS['TL_LANG']['tl_module']['address'] = ['Address', 'Enter the physical address.'];
$GLOBALS['TL_LANG']['tl_module']['phone'] = ['Phone number', 'Enter the contact phone number.'];
$GLOBALS['TL_LANG']['tl_module']['email'] = ['Email address', 'Enter the email address.'];
$GLOBALS['TL_LANG']['tl_module']['serviceHours'] = ['Service hours note', 'E.g. "24/7 Service".'];
$GLOBALS['TL_LANG']['tl_module']['facebook'] = ['Facebook URL', 'Enter the Facebook profile URL.'];
$GLOBALS['TL_LANG']['tl_module']['twitter'] = ['Twitter URL', 'Enter the Twitter profile URL.'];
$GLOBALS['TL_LANG']['tl_module']['instagram'] = ['Instagram URL', 'Enter the Instagram profile URL.'];
$GLOBALS['TL_LANG']['tl_module']['linkedin'] = ['LinkedIn URL', 'Enter the LinkedIn profile URL.'];
$GLOBALS['TL_LANG']['tl_module']['gallery'] = ['Gallery images', 'Select multiple images for the footer gallery.'];


// ============= Copyright ===============
$GLOBALS['TL_LANG']['tl_module']['copyrightText'] = ['Copyright text', 'Text to display on the left side'];
$GLOBALS['TL_LANG']['tl_module']['designerText'] = ['Designer credit', 'Text to show on the right side'];

// ============= About me ===================
$GLOBALS['TL_LANG']['tl_module']['aboutTitle'] = ['Section Title', 'The title of the About Me section.'];
$GLOBALS['TL_LANG']['tl_module']['aboutHeadline'] = ['Headline', 'Main heading of the About Me section.'];
$GLOBALS['TL_LANG']['tl_module']['aboutText'] = ['About Text', 'The main descriptive text.'];
$GLOBALS['TL_LANG']['tl_module']['aboutItemsLeft'] = ['Checklist Left', 'Checklist items on the left side.'];
$GLOBALS['TL_LANG']['tl_module']['aboutItemsRight'] = ['Checklist Right', 'Checklist items on the right side.'];
$GLOBALS['TL_LANG']['tl_module']['aboutButtonLabel'] = ['Button Label', 'Label for the call-to-action button.'];
$GLOBALS['TL_LANG']['tl_module']['aboutVideoUrl'] = ['Video URL', 'Link to the background video.'];


// ============= Contact ===================
$GLOBALS['TL_LANG']['tl_module']['title'] = ['Title', 'The headline of the contact section.'];
$GLOBALS['TL_LANG']['tl_module']['description'] = ['Description', 'Introductory text or explanation.'];
$GLOBALS['TL_LANG']['tl_module']['ncNotification'] = ['Notification', 'Choose the notification center template to use.'];
