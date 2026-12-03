<?php

declare(strict_types=1);

namespace App\Tests\Controller;

use Symfony\Bundle\FrameworkBundle\Test\WebTestCase;

final class ContactCardTest extends WebTestCase
{
    public function testTheBusinessCardScanOffersTheContactCard(): void
    {
        $client = static::createClient();

        $crawler = $client->request('GET', '/?mtm_campaign=business-card&mtm_medium=print&mtm_kwd=2612');

        self::assertResponseIsSuccessful();
        self::assertStringContainsString('Speichern Sie meinen Kontakt', $crawler->filter('main')->text());
        self::assertCount(1, $crawler->filter('main a[href="/kontakt.vcf"]'));
    }

    public function testAnyOtherVisitFindsTheContactCardInTheFooterOnly(): void
    {
        $client = static::createClient();

        $crawler = $client->request('GET', '/?mtm_campaign=flyer&mtm_medium=print&mtm_kwd=2612');

        self::assertResponseIsSuccessful();
        self::assertCount(0, $crawler->filter('main a[href="/kontakt.vcf"]'));
        self::assertCount(1, $crawler->filter('footer a[href="/kontakt.vcf"]'));
    }

    public function testTheContactCardDownloadsAsVCard(): void
    {
        $client = static::createClient();

        $client->request('GET', '/kontakt.vcf');

        self::assertResponseIsSuccessful();
        self::assertResponseHeaderSame('Content-Type', 'text/vcard; charset=UTF-8');
        self::assertResponseHeaderSame('Content-Disposition', 'attachment; filename="krausgebaut-von-marcel-kraus.vcf"');
        $card = (string) $client->getResponse()->getContent();
        self::assertStringStartsWith("BEGIN:VCARD\r\nVERSION:3.0\r\n", $card);
        self::assertStringContainsString("ORG:krausgebaut von Marcel Kraus\r\n", $card);
        self::assertStringContainsString("TITLE:Softwareentwickler iOS/Web\\, Internet- & IT-Dienstleister\r\n", $card);
        self::assertStringContainsString("EMAIL;TYPE=WORK:mail@krausgebaut.de\r\n", $card);
        self::assertStringContainsString("TEL;TYPE=CELL:+49 151 47828523\r\n", $card);
        self::assertStringEndsWith("END:VCARD\r\n", $card);
    }
}
