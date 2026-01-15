<?php
// contao/languages/de/modules.php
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
    'Benutzerdefinierte ersten Kartenansicht',
    'Das front end module für die Benutzerdefinierte ersten Kartenansicht.',
];
$GLOBALS['TL_LANG']['FMD'][FirstCardViewListModule::TYPE] = [
    'Benutzerdefinierte Liste der ersten Kartenansicht',
    'Das front end module für die Benutzerdefinierte Liste der ersten Kartenansicht Session.',
];


$GLOBALS['TL_LANG']['FMD'][SecondCardViewModule::TYPE] = [
    'Benutzerdefinierte zweite Kartenansicht',
    'Das front end module für die Benutzerdefinierte zweite Kartenansicht.',
];
$GLOBALS['TL_LANG']['FMD'][SecondCardViewListModule::TYPE] = [
    'Benutzerdefinierte Liste der zweite Kartenansicht',
    'Das front end module für die Benutzerdefinierte Liste der zweite Kartenansicht Session.',
];


$GLOBALS['TL_LANG']['FMD'][ThirdCardViewModule::TYPE] = [
    'Benutzerdefinierte dritte Kartenansicht',
    'Ein Frontend-Modul für die dritte Kartenansicht.',
];
$GLOBALS['TL_LANG']['FMD'][ThirdCardViewListModule::TYPE] = [
    'Benutzerdefinierte Liste der dritten Kartenansichten',
    'Ein Frontend-Modul zur Darstellung mehrerer dritter Kartenansichten.',
];

$GLOBALS['TL_LANG']['FMD'][FooterModule::TYPE] = [
    'Fußzeile',
    'Benutzerdefiniertes Frontend-Modul mit Newsletter, Kontaktangaben und Galerie.',
];
$GLOBALS['TL_LANG']['FMD'][CopyrightModule::TYPE] = [
    'Copyright',
    'Frontend-Modul zur Anzeige von Urheberrecht und Designer-Nennung.',
];
$GLOBALS['TL_LANG']['FMD'][AboutMeModule::TYPE] = [
    'Über mich',
    'Frontend-Modul mit Biografie, Video und hervorgehobenen Eigenschaften.',
];
$GLOBALS['TL_LANG']['FMD'][ContactFormModule::TYPE] = [
    'Kontaktformular',
    'Benutzerdefiniertes Kontaktformular mit Anbindung an den Notification Center.',
];



$GLOBALS['TL_LANG']['tl_module'][FirstCardViewModule::TYPE] = ['Module', 'Wählen Sie die darzustellenden Module der ersten Kartenansicht aus.'];
$GLOBALS['TL_LANG']['tl_module'][SecondCardViewModule::TYPE] = ['Module', 'Wählen Sie die darzustellenden Module der zweiten Kartenansicht aus.'];
$GLOBALS['TL_LANG']['tl_module'][ThirdCardViewModule::TYPE] = ['Module', 'Wählen Sie die darzustellenden Module der dritten Kartenansicht aus.'];


$GLOBALS['TL_LANG']['tl_module']['third_card_view_modules'] = ['Module', 'Wählen Sie die darzustellenden Module der dritten Kartenansicht aus.'];
$GLOBALS['TL_LANG']['tl_module']['subTitle'] = ['Modul-Untertitel', 'Der Badge-Titel, der über dem Kartentitel angezeigt wird.'];
$GLOBALS['TL_LANG']['tl_module']['eventTime'] = ['Uhrzeit', 'Geben Sie die Zeitspanne an (z.B. 10:00 Uhr - 12:00 Uhr).'];
$GLOBALS['TL_LANG']['tl_module']['location'] = ['Ort', 'Geben Sie den Ortsnamen ein.'];


// ================= Footer ==================
$GLOBALS['TL_LANG']['tl_module']['footerTitle1'] = ['Footer-Titel links', 'Geben Sie den ersten Teil des Footer-Titels ein.'];
$GLOBALS['TL_LANG']['tl_module']['footerTitle2'] = ['Footer-Titel rechts', 'Geben Sie den zweiten Teil des Footer-Titels ein.'];
$GLOBALS['TL_LANG']['tl_module']['footerText'] = ['Footer-Text', 'Geben Sie den Haupttext im Footer ein.'];
$GLOBALS['TL_LANG']['tl_module']['newsletterTitle'] = ['Newsletter-Titel', 'Titel des Newsletter-Bereichs.'];
$GLOBALS['TL_LANG']['tl_module']['openingHours'] = ['Öffnungszeiten', 'Geben Sie die wöchentlichen Öffnungszeiten ein.'];
$GLOBALS['TL_LANG']['tl_module']['address'] = ['Adresse', 'Geben Sie die physische Adresse ein.'];
$GLOBALS['TL_LANG']['tl_module']['phone'] = ['Telefonnummer', 'Geben Sie die Telefonnummer ein.'];
$GLOBALS['TL_LANG']['tl_module']['email'] = ['E-Mail-Adresse', 'Geben Sie die E-Mail-Adresse ein.'];
$GLOBALS['TL_LANG']['tl_module']['serviceHours'] = ['Servicezeiten Hinweis', 'Z.B. "24/7 Service".'];
$GLOBALS['TL_LANG']['tl_module']['facebook'] = ['Facebook-URL', 'URL zum Facebook-Profil.'];
$GLOBALS['TL_LANG']['tl_module']['twitter'] = ['Twitter-URL', 'URL zum Twitter-Profil.'];
$GLOBALS['TL_LANG']['tl_module']['instagram'] = ['Instagram-URL', 'URL zum Instagram-Profil.'];
$GLOBALS['TL_LANG']['tl_module']['linkedin'] = ['LinkedIn-URL', 'URL zum LinkedIn-Profil.'];
$GLOBALS['TL_LANG']['tl_module']['gallery'] = ['Galeriebilder', 'Wählen Sie mehrere Bilder für die Galerie aus.'];


// ============= Copyright ===============
$GLOBALS['TL_LANG']['tl_module']['copyrightText'] = ['Copyright-Text', 'Text, der auf der linken Seite angezeigt wird'];
$GLOBALS['TL_LANG']['tl_module']['designerText'] = ['Designer-Angabe', 'Text, der rechts angezeigt wird'];


// ============= About me ===================
$GLOBALS['TL_LANG']['tl_module']['aboutTitle'] = ['Über-Titel', 'Titel über der Hauptüberschrift'];
$GLOBALS['TL_LANG']['tl_module']['aboutHeadline'] = ['Hauptüberschrift', 'Die große Hauptüberschrift im Modul'];
$GLOBALS['TL_LANG']['tl_module']['aboutText'] = ['Beschreibungstext', 'Ein ausführlicher Beschreibungstext über die Person'];
$GLOBALS['TL_LANG']['tl_module']['aboutItemsLeft'] = ['Liste links', 'Liste von Punkten für die linke Spalte'];
$GLOBALS['TL_LANG']['tl_module']['aboutItemsRight'] = ['Liste rechts', 'Liste von Punkten für die rechte Spalte'];
$GLOBALS['TL_LANG']['tl_module']['aboutButtonLabel'] = ['Button-Text', 'Text des Buttons unter der Beschreibung'];
$GLOBALS['TL_LANG']['tl_module']['aboutVideoUrl'] = ['YouTube Video-URL', 'Die URL des eingebetteten Videos für das Modul'];
$GLOBALS['TL_LANG']['tl_module']['mod_about_me_legend'] = 'Über mich-Einstellungen';


// ============= Contact ===================
$GLOBALS['TL_LANG']['tl_module']['title'] = ['Titel', 'Die Überschrift für den Kontaktbereich.'];
$GLOBALS['TL_LANG']['tl_module']['description'] = ['Beschreibung', 'Einleitender Text oder Erläuterung.'];
$GLOBALS['TL_LANG']['tl_module']['ncNotification'] = ['Benachrichtigung', 'Wähle die Notification-Center-Vorlage.'];

