<?php

declare(strict_types=1);

namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\DependencyInjection\Attribute\Autowire;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Routing\Generator\UrlGeneratorInterface;

final class ContactCardController extends AbstractController
{
    public function __construct(
        #[Autowire('%app.contact_email_address%')]
        private readonly string $contactEmailAddress,
        #[Autowire('%app.linkedin_url%')]
        private readonly string $linkedinUrl,
        #[Autowire('%app.phone_number%')]
        private readonly string $phoneNumber,
        #[Autowire('%app.whats_app_url%')]
        private readonly string $whatsAppUrl,
    ) {
    }

    // vCard 3.0, which every address book reads; item labels name the extra links on Apple devices.
    #[Route('/kontakt.vcf', name: 'app_contact_card', methods: ['GET'])]
    public function contactCard(): Response
    {
        $lines = [
            'BEGIN:VCARD',
            'VERSION:3.0',
            'N:Kraus;Marcel;;;',
            'FN:Marcel Kraus',
            'ORG:krausgebaut von Marcel Kraus',
            'TITLE:Softwareentwickler iOS/Web\\, Internet- & IT-Dienstleister',
            'ADR;TYPE=WORK:;;Bonner Str. 88;Erftstadt;;50374;Deutschland',
            'TEL;TYPE=CELL:'.$this->phoneNumber,
            'EMAIL;TYPE=WORK:'.$this->contactEmailAddress,
            'URL:'.$this->generateUrl('app_homepage', [], UrlGeneratorInterface::ABSOLUTE_URL),
            'item1.URL:'.$this->whatsAppUrl,
            'item1.X-ABLabel:WhatsApp',
            'item2.URL:'.$this->linkedinUrl,
            'item2.X-ABLabel:LinkedIn',
            'END:VCARD',
        ];

        return new Response(implode("\r\n", $lines)."\r\n", Response::HTTP_OK, [
            'Content-Disposition' => 'attachment; filename="krausgebaut-von-marcel-kraus.vcf"',
            'Content-Type' => 'text/vcard; charset=UTF-8',
        ]);
    }
}
