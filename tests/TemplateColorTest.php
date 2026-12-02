<?php

declare(strict_types=1);

namespace App\Tests;

use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;

final class TemplateColorTest extends TestCase
{
    // A literal that has the shape of a hex color but is none, so the rest of its
    // template stays checked.
    private const NOT_A_COLOR = [
        // The suite number in RevenueCat's postal address.
        'content/data-privacy.html.twig' => '#3003',
    ];

    // Not after a word character, a slash or an ampersand, so neither a fragment
    // in a URL nor an entity such as `&#8211;` counts.
    private const HEX_COLOR = '/(?<![\w\/&])#(?:[0-9a-f]{8}|[0-9a-f]{6}|[0-9a-f]{3,4})\b/i';

    #[DataProvider('templates')]
    public function testATemplateNamesItsColorsByToken(string $template): void
    {
        $source = (string) file_get_contents(self::templateDirectory().'/'.$template);

        if (isset(self::NOT_A_COLOR[$template])) {
            $source = str_replace(self::NOT_A_COLOR[$template], '', $source);
        }

        self::assertDoesNotMatchRegularExpression(self::HEX_COLOR, $source, "{$template} carries a hex color; use its token.");
    }

    /**
     * @return iterable<string, array{string}>
     */
    public static function templates(): iterable
    {
        $directory = self::templateDirectory();
        $files = new \RecursiveIteratorIterator(new \RecursiveDirectoryIterator($directory, \FilesystemIterator::SKIP_DOTS));

        foreach ($files as $file) {
            $template = substr($file->getPathname(), \strlen($directory) + 1);

            yield $template => [$template];
        }
    }

    private static function templateDirectory(): string
    {
        return \dirname(__DIR__).'/templates';
    }
}
