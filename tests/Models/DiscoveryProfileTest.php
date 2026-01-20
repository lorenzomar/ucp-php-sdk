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
use UCP\Models\DiscoveryProfile;

class DiscoveryProfileTest extends TestCase
{
    public function testCanCreateDiscoveryProfile(): void
    {
        $capability = new Capability(
            name: 'dev.ucp.shopping.checkout',
            version: '2026-01-01',
            spec: 'https://ucp.dev/spec/checkout',
            schema: 'https://ucp.dev/schema/checkout.json'
        );

        $profile = new DiscoveryProfile(
            version: '2026-01-01',
            services: ['dev.ucp.shopping' => ['transport' => 'rest']],
            capabilities: [$capability]
        );

        $this->assertSame('2026-01-01', $profile->version);
        $this->assertIsArray($profile->services);
        $this->assertCount(1, $profile->capabilities);
    }

    public function testCanCreateDiscoveryProfileFromArray(): void
    {
        $data = [
            'version' => '2026-01-01',
            'services' => ['dev.ucp.shopping' => ['transport' => 'rest']],
            'capabilities' => [
                [
                    'name' => 'dev.ucp.shopping.checkout',
                    'version' => '2026-01-01',
                    'spec' => 'https://ucp.dev/spec/checkout',
                    'schema' => 'https://ucp.dev/schema/checkout.json',
                ],
            ],
        ];

        $profile = DiscoveryProfile::fromArray($data);

        $this->assertSame('2026-01-01', $profile->version);
        $this->assertCount(1, $profile->capabilities);
    }

    public function testCanConvertDiscoveryProfileToArray(): void
    {
        $capability = new Capability(
            name: 'dev.ucp.shopping.checkout',
            version: '2026-01-01',
            spec: 'https://ucp.dev/spec/checkout',
            schema: 'https://ucp.dev/schema/checkout.json'
        );

        $profile = new DiscoveryProfile(
            version: '2026-01-01',
            services: ['dev.ucp.shopping' => ['transport' => 'rest']],
            capabilities: [$capability]
        );

        $array = $profile->toArray();

        $this->assertSame('2026-01-01', $array['version']);
        $this->assertArrayHasKey('services', $array);
        $this->assertArrayHasKey('capabilities', $array);
        $this->assertCount(1, $array['capabilities']);
    }

    public function testCanConvertDiscoveryProfileToJson(): void
    {
        $capability = new Capability(
            name: 'dev.ucp.shopping.checkout',
            version: '2026-01-01',
            spec: 'https://ucp.dev/spec/checkout',
            schema: 'https://ucp.dev/schema/checkout.json'
        );

        $profile = new DiscoveryProfile(
            version: '2026-01-01',
            services: ['dev.ucp.shopping' => ['transport' => 'rest']],
            capabilities: [$capability]
        );

        $json = $profile->toJson();
        $this->assertJson($json);

        $decoded = json_decode($json, true);
        $this->assertSame('2026-01-01', $decoded['version']);
    }

    public function testCanCreateDiscoveryProfileFromJson(): void
    {
        $json = json_encode([
            'version' => '2026-01-01',
            'services' => ['dev.ucp.shopping' => ['transport' => 'rest']],
            'capabilities' => [
                [
                    'name' => 'dev.ucp.shopping.checkout',
                    'version' => '2026-01-01',
                    'spec' => 'https://ucp.dev/spec/checkout',
                    'schema' => 'https://ucp.dev/schema/checkout.json',
                ],
            ],
        ]);

        $profile = DiscoveryProfile::fromJson($json);

        $this->assertSame('2026-01-01', $profile->version);
        $this->assertCount(1, $profile->capabilities);
    }
}
