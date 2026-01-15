<?php
namespace Pda\SchoolBundle\Primary\LayoutPrimarySchoolBundle\Modules;

use Contao\CoreBundle\Controller\FrontendModule\AbstractFrontendModuleController;
use Contao\CoreBundle\DependencyInjection\Attribute\AsFrontendModule;
use Contao\ModuleModel;
use Contao\Template;
use Contao\System;
use Symfony\Component\HttpFoundation\RedirectResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Mailer\MailerInterface;
use Symfony\Component\Mime\Email;

#[AsFrontendModule(ContactFormModule::TYPE, category: 'PDA module', name: 'Custom contact form module', template: 'mod_contact_form')]
class ContactFormModule extends AbstractFrontendModuleController
{
    public const TYPE = 'mod_contact_form';

    private MailerInterface $mailer;

    public function __construct(MailerInterface $mailer)
    {
        $this->mailer = $mailer;
    }

    protected function getResponse(Template $template, ModuleModel $model, Request $request): Response
    {
        $template->title = $model->title;
        $template->description = $model->description;
        $template->address = $model->address;
        $template->email = $model->email;
        $template->phone = $model->phone;
        $template->formAction = $request->getUri();
        $template->request_token = System::getContainer()->get('contao.csrf.token_manager')->getDefaultTokenValue();

        $session = $request->getSession();
        $template->successMessage = $session->getFlashBag()->get('contact_success')[0] ?? null;

        if ($request->getMethod() === Request::METHOD_POST) {
            $name = trim($request->request->get('name'));
            $email = trim($request->request->get('email'));
            $message = trim($request->request->get('message'));

            if ($name && $email && $message) {
                // Baue die Mail
                $mail = (new Email())
                    ->from('piamkevin67@gmail.com') // oder deine Domain
                    ->to('talomkevin2017@gmail.com')
                    ->replyTo($email) // damit du dem Benutzer direkt antworten kannst
                    ->subject('Neue Nachricht von ' . $name)
                    ->text("Absender: $name <$email>\n\nNachricht:\n$message");

                $this->mailer->send($mail);

                // 🎉 Flash-Nachricht setzen
                $session->getFlashBag()->add('contact_success', 'Vielen Dank! Deine Nachricht wurde erfolgreich gesendet.');
            }

            return new RedirectResponse($request->getUri()); // Reload + Reset
        }

        return $template->getResponse();
    }
}
