<?php

/**
 * This file is part of coisa/factory.
 *
 * This source file is subject to the license that is bundled
 * with this source code in the file LICENSE.
 *
 * @link      https://github.com/coisa/factory
 * @copyright Copyright (c) 2020-2022 Felipe Sayão Lobato Abreu <github@felipeabreu.com.br>
 * @license   https://opensource.org/licenses/MIT MIT License
 */

declare(strict_types=1);

namespace CoiSA\Factory\Tests;

use CoiSA\Factory\Attribute\FactoryAttribute;
use PHPUnit\Framework\TestCase;

final class FactoryAttributeTest extends TestCase
{
    public function testPreservesTheProvidedFactoryName(): void
    {
        $attribute = new FactoryAttribute('product.factory');

        self::assertSame('product.factory', $attribute->factory);
    }
}
