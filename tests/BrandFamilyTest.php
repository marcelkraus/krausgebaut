<?php

declare(strict_types=1);

namespace App\Tests;

use PHPUnit\Framework\Attributes\DataProvider;
use Symfony\Bundle\FrameworkBundle\Test\WebTestCase;

// krausgedruckt shares the tokens, the gray ramp and the bracket of header,
// footer and container with this site, so the two sit at the same measurements.
final class BrandFamilyTest extends WebTestCase
{
    // Fixed values, read off the brand master; a conversion from oklch pulls each
    // one back into sRGB a little differently.
    private const PETROL = '#005F78';

    /**
     * @return iterable<string, array{string}>
     */
    public static function pages(): iterable
    {
        yield 'case study' => ['/referenzen/schrauberfuchs'];
        yield 'homepage' => ['/'];
        yield 'imprint' => ['/impressum'];
        yield 'privacy' => ['/datenschutz'];
    }

    /**
     * @return iterable<string, array{string}>
     */
    public static function legalPages(): iterable
    {
        yield 'imprint' => ['/impressum'];
        yield 'privacy' => ['/datenschutz'];
    }

    public function testTheAccentTokensBindToThePetrolSteps(): void
    {
        $stylesheet = (string) file_get_contents(\dirname(__DIR__).'/public/css/input.css');

        $tokens = [
            'accent' => 'cyan-800',
            'accent-hover' => 'cyan-900',
            'accent-on-dark' => 'cyan-600',
            'accent-on-light' => 'cyan-800',
            'accent-on-light-hover' => 'cyan-900',
        ];

        foreach ($tokens as $token => $step) {
            self::assertStringContainsString("--color-{$token}: var(--color-{$step});", $stylesheet, $token);
        }
    }

    // Petrol misses AA as type on a dark ground, so accent type names its ground.
    public function testAccentTypeAlwaysCarriesItsRoleSuffix(): void
    {
        $files = new \RecursiveIteratorIterator(new \RecursiveDirectoryIterator(\dirname(__DIR__).'/templates', \FilesystemIterator::SKIP_DOTS));

        foreach ($files as $file) {
            $source = (string) file_get_contents($file->getPathname());

            self::assertDoesNotMatchRegularExpression('/\btext-accent(?:-hover)?(?![\w-])/', $source, $file->getFilename());
        }
    }

    // neutral-500 misses AA on every light ground but white, neutral-400 on every
    // light ground at all.
    #[DataProvider('pages')]
    public function testEachGrayStepStandsOnTheGroundItCarries(string $path): void
    {
        $crawler = static::createClient()->request('GET', $path);

        foreach ($crawler->filter('[class*="text-neutral-400"], [class*="text-neutral-500"]') as $element) {
            \assert($element instanceof \DOMElement);
            $steps = preg_grep('/(?:^|:)text-neutral-[45]00$/', self::classes($element));

            if ([] === $steps) {
                continue;
            }

            $ground = self::ground($element);
            $allowed = str_ends_with((string) reset($steps), '500') ? ['white'] : ['neutral-900', 'neutral-950'];
            $text = trim(mb_substr((string) $element->textContent, 0, 40));

            self::assertContains($ground, $allowed, "{$path}: “{$text}” in ".implode(' ', $steps)." on {$ground}");
        }
    }

    #[DataProvider('pages')]
    public function testTheHeaderIsTheFamilyGrid(string $path): void
    {
        $crawler = static::createClient()->request('GET', $path);

        $grid = $crawler->filter('header > div')->first();

        foreach (['grid-cols-[auto_1fr_auto]', 'h-20', 'lg:grid-cols-[10rem_1fr_auto]', 'lg:px-8', 'max-w-6xl', 'mx-auto', 'px-6'] as $class) {
            self::assertContains($class, self::classes($grid->getNode(0)), $class);
        }
    }

    #[DataProvider('pages')]
    public function testTheFooterIsTheFamilyGrid(string $path): void
    {
        $crawler = static::createClient()->request('GET', $path);

        $container = $crawler->filter('footer > div')->first();

        foreach (['lg:px-8', 'max-w-6xl', 'mx-auto', 'px-6'] as $class) {
            self::assertContains($class, self::classes($container->getNode(0)), $class);
        }

        self::assertContains('md:grid-cols-[1.5fr_1fr_1fr]', self::classes($crawler->filter('footer > div > div')->getNode(0)));
    }

    #[DataProvider('legalPages')]
    public function testALegalPageClearsTheHeaderAtTheFamilyMeasurements(string $path): void
    {
        $crawler = static::createClient()->request('GET', $path);

        $article = $crawler->filter('main > article');

        foreach (['lg:pt-40', 'max-w-3xl', 'mx-auto', 'pt-36'] as $class) {
            self::assertContains($class, self::classes($article->getNode(0)), $class);
        }
    }

    public function testTheContactButtonCarriesASalesVerb(): void
    {
        $crawler = static::createClient()->request('GET', '/');

        $label = trim($crawler->filter('header a[href$="#kontakt"]')->first()->text());

        self::assertNotSame('Kontakt', $label);
        self::assertNotSame('', $label);
    }

    // Without the tabindex Safari leaves focus on the link, and the next tab
    // returns to the header.
    public function testTheSkipLinkHandsFocusToMain(): void
    {
        $crawler = static::createClient()->request('GET', '/');

        self::assertCount(1, $crawler->filter('body a[href="#main"]'));
        self::assertSame('-1', $crawler->filter('main#main')->attr('tabindex'));
    }

    // Otherwise a link sends the visitor to a section whose name they never see.
    public function testANavigationLabelMatchesItsSectionEyebrowWordForWord(): void
    {
        $crawler = static::createClient()->request('GET', '/');

        $links = $crawler->filter('nav[aria-label="Hauptnavigation"] a');
        self::assertGreaterThan(0, $links->count());

        foreach ($links as $link) {
            \assert($link instanceof \DOMElement);
            $section = (string) parse_url($link->getAttribute('href'), \PHP_URL_FRAGMENT);
            $eyebrow = $crawler->filter("#{$section} .font-mono.uppercase")->first();

            self::assertSame(trim($link->textContent), trim($eyebrow->text()), "#{$section}");
        }
    }

    public function testTheFaviconTileIsPetrolAtAnIntrinsicSize(): void
    {
        $svg = new \DOMDocument();
        $svg->load(\dirname(__DIR__).'/public/favicon.svg');
        $root = $svg->documentElement;
        \assert($root instanceof \DOMElement);

        self::assertNotSame('', $root->getAttribute('width'));
        self::assertNotSame('', $root->getAttribute('height'));

        $tile = $svg->getElementsByTagName('rect')->item(0);
        \assert($tile instanceof \DOMElement);
        self::assertSame(self::PETROL, strtoupper($tile->getAttribute('fill')));
    }

    // The address is compared across the web, so it has one spelling everywhere.
    #[DataProvider('legalPages')]
    public function testThePostalAddressKeepsItsOneSpelling(string $path): void
    {
        static::createClient()->request('GET', $path);

        self::assertSelectorTextContains('main', 'Bonner Str. 88');
        self::assertSelectorTextContains('main', '50374 Erftstadt');
        self::assertSelectorTextNotContains('main', 'Bonner Straße');
    }

    /**
     * @return list<string>
     */
    private static function classes(?\DOMNode $node): array
    {
        return $node instanceof \DOMElement ? preg_split('/\s+/', trim($node->getAttribute('class'))) ?: [] : [];
    }

    // The nearest solid ground: a translucent one such as `bg-white/90` lets the
    // ground beneath show through, so it does not count.
    private static function ground(\DOMElement $element): string
    {
        for ($node = $element; $node instanceof \DOMElement; $node = $node->parentNode) {
            foreach (self::classes($node) as $class) {
                if (preg_match('/^bg-((?:white|black)|[a-z]+-\d{2,3}|accent[\w-]*)$/', $class, $match)) {
                    return $match[1];
                }
            }
        }

        return 'none';
    }
}
