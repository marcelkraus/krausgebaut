<?php

declare(strict_types=1);

namespace App\Tests\Controller;

use Symfony\Bundle\FrameworkBundle\Test\WebTestCase;

final class ContentTest extends WebTestCase
{
    public function testEveryServiceIsRendered(): void
    {
        $client = static::createClient();
        $client->request('GET', '/');
        $body = (string) $client->getResponse()->getContent();

        foreach (self::content('services.json') as $entry) {
            self::assertStringContainsString(
                htmlspecialchars($entry['title'], ENT_QUOTES),
                $body,
                sprintf('The service “%s” reaches the page', $entry['title'])
            );
        }
    }

    public function testEveryReferenceIsRendered(): void
    {
        $client = static::createClient();
        $client->request('GET', '/');
        $body = (string) $client->getResponse()->getContent();

        foreach (self::content('references.json') as $entry) {
            self::assertStringContainsString(
                htmlspecialchars($entry['title'], ENT_QUOTES),
                $body,
                sprintf('The reference “%s” reaches the page', $entry['title'])
            );
        }
    }

    public function testServicesAndReferencesAreKeptAlphabetical(): void
    {
        // File order is rendered order; the featured service sits last on purpose.
        foreach (['references.json', 'services.json'] as $file) {
            $entries = array_values(array_filter(
                self::content($file),
                static fn (array $entry): bool => ($entry['feature'] ?? false) === false
            ));
            $titles = array_column($entries, 'title');
            $sorted = $titles;
            usort($sorted, static fn (string $a, string $b): int => strcmp(
                self::sortKey($a),
                self::sortKey($b)
            ));

            self::assertSame($sorted, $titles, sprintf('%s is ordered by title', $file));
        }
    }

    public function testTheFeaturedServiceSitsLastAndAloneInItsPanel(): void
    {
        $featured = array_filter(
            self::content('services.json'),
            static fn (array $entry): bool => ($entry['feature'] ?? false) === true
        );

        self::assertLessThanOrEqual(1, \count($featured), 'At most one service is featured');

        if ([] === $featured) {
            return;
        }

        $all = self::content('services.json');
        self::assertTrue(
            (bool) (end($all)['feature'] ?? false),
            'The featured service is the last entry in the file'
        );
    }

    public function testTheTestimonialsSectionStaysHiddenWhileThereAreNone(): void
    {
        $client = static::createClient();
        $client->request('GET', '/');

        $present = [] !== self::content('testimonials.json');

        if ($present) {
            self::assertSelectorExists('blockquote');

            return;
        }

        self::assertSelectorNotExists('blockquote');
    }

    public function testACaseStudyRendersTheChaptersFromItsEntry(): void
    {
        $client = static::createClient();
        $client->request('GET', '/referenzen/schrauberfuchs');

        self::assertSelectorTextContains('body', 'Ausgangslage');
        self::assertSelectorTextContains('body', 'Lösung');
        self::assertSelectorTextContains('body', 'Ergebnis');
    }

    /**
     * German collation by hand: strcoll needs a de_DE locale a CI runner lacks.
     */
    private static function sortKey(string $title): string
    {
        return strtolower(strtr($title, [
            'Ä' => 'A', 'Ö' => 'O', 'Ü' => 'U', 'ß' => 'ss',
            'ä' => 'a', 'ö' => 'o', 'ü' => 'u',
        ]));
    }

    /**
     * @return list<array<string, mixed>>
     */
    private static function content(string $file): array
    {
        $path = \dirname(__DIR__, 2).'/config/content/'.$file;
        $decoded = json_decode((string) file_get_contents($path), true);

        return \is_array($decoded) ? $decoded : [];
    }
}
