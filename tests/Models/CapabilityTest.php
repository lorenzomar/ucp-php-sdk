<?php
/**
 * Copyright 2026 UCP Authors
 *
 * Licensed under the Apache License, Version 2.0 (the "License");
 * you may not use this file except in compliance with the License.
 * You may obtain a copy of the License at
 *
 *     http://www.apache.org/licenses/LICENSE-2.0
 *
 * Unless required by applicable law or agreed to in writing, software
 * distributed under the License is distributed on an "AS IS" BASIS,
 * WITHOUT WARRANTIES OR CONDITIONS OF ANY KIND, either express or implied.
 * See the License for the specific language governing permissions and
 * limitations under the License.
 */

declare(strict_types=1);

namespace UCP\Tests\Models;

use PHPUnit\Framework\TestCase;
use UCP\Models\Capability;

class CapabilityTest extends TestCase
{
    public function testCanCreateCapability(): void
    {
        $capability = new Capability(
            name: 'dev.ucp.shopping.checkout',
            version: '2026-01-01',
            spec: 'https://ucp.dev/spec/checkout',
            schema: 'https://ucp.dev/schema/checkout.json'
        );

        $this->assertSame('dev.ucp.shopping.checkout', $capability->name);
        $this->assertSame('2026-01-01', $capability->version);
        $this->assertSame('https://ucp.dev/spec/checkout', $capability->spec);
        $this->assertSame('https://ucp.dev/schema/checkout.json', $capability->schema);
        $this->assertFalse($capability->isExtension());
    }

    public function testCanCreateCapabilityFromArray(): void
    {
        $data = [
            'name' => 'dev.ucp.shopping.checkout',
            'version' => '2026-01-01',
            'spec' => 'https://ucp.dev/spec/checkout',
            'schema' => 'https://ucp.dev/schema/checkout.json',
        ];

        $capability = Capability::fromArray($data);

        $this->assertSame('dev.ucp.shopping.checkout', $capability->name);
        $this->assertSame('2026-01-01', $capability->version);
    }

    public function testCanConvertCapabilityToArray(): void
    {
        $capability = new Capability(
            name: 'dev.ucp.shopping.checkout',
            version: '2026-01-01',
            spec: 'https://ucp.dev/spec/checkout',
            schema: 'https://ucp.dev/schema/checkout.json'
        );

        $array = $capability->toArray();

        $this->assertSame('dev.ucp.shopping.checkout', $array['name']);
        $this->assertSame('2026-01-01', $array['version']);
        $this->assertSame('https://ucp.dev/spec/checkout', $array['spec']);
        $this->assertSame('https://ucp.dev/schema/checkout.json', $array['schema']);
    }

    public function testIsExtensionReturnsTrueWhenExtendsIsSet(): void
    {
        $capability = new Capability(
            name: 'dev.ucp.shopping.discount',
            version: '2026-01-01',
            extends: 'dev.ucp.shopping.checkout'
        );

        $this->assertTrue($capability->isExtension());
    }

    public function testConfigIsIncludedInArrayWhenSet(): void
    {
        $config = ['some' => 'config'];
        $capability = new Capability(
            name: 'dev.ucp.shopping.checkout',
            version: '2026-01-01',
            config: $config
        );

        $array = $capability->toArray();

        $this->assertSame($config, $array['config']);
    }

    public function testOptionalFieldsAreNotIncludedInArrayWhenNull(): void
    {
        $capability = new Capability(
            name: 'dev.ucp.shopping.checkout',
            version: '2026-01-01'
        );

        $array = $capability->toArray();

        $this->assertArrayNotHasKey('spec', $array);
        $this->assertArrayNotHasKey('schema', $array);
        $this->assertArrayNotHasKey('extends', $array);
        $this->assertArrayNotHasKey('config', $array);
    }
}
