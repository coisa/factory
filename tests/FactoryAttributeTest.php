<?php

declare(strict_types=1);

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

namespace CoiSA\Factory;

use CoiSA\Factory\Attribute\FactoryAttribute;
use CoiSA\Factory\CallableFactory;
use PHPUnit\Framework\TestCase;
use stdClass;

/**
 * @requires PHP 8.0
 * @covers \CoiSA\Factory\Attribute\FactoryAttribute
 */
final class FactoryAttributeTest extends TestCase
{
    public function testReturnsTheProvidedFactory(): void
    {
        $factory = new CallableFactory(static fn () => new stdClass());
        $attribute = new FactoryAttribute($factory);

        self::assertSame($factory, $attribute->getFactory());
    }
}
