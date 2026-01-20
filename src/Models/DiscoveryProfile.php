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

namespace UCP\Models;

/**
 * UCP Discovery Profile
 * 
 * Full UCP metadata for /.well-known/ucp discovery.
 */
class DiscoveryProfile
{
    /**
     * @param string $version UCP protocol version in YYYY-MM-DD format
     * @param array<string, mixed> $services Service definitions keyed by reverse-domain service name
     * @param array<Capability> $capabilities Supported capabilities and extensions
     */
    public function __construct(
        public readonly string $version,
        public readonly array $services,
        public readonly array $capabilities
    ) {
    }

    /**
     * Create a DiscoveryProfile from an array
     */
    public static function fromArray(array $data): self
    {
        return new self(
            version: $data['version'],
            services: $data['services'],
            capabilities: array_map(
                fn($cap) => Capability::fromArray($cap),
                $data['capabilities']
            )
        );
    }

    /**
     * Convert the DiscoveryProfile to an array
     */
    public function toArray(): array
    {
        return [
            'version' => $this->version,
            'services' => $this->services,
            'capabilities' => array_map(
                fn($cap) => $cap->toArray(),
                $this->capabilities
            ),
        ];
    }

    /**
     * Convert the DiscoveryProfile to JSON
     */
    public function toJson(): string
    {
        return json_encode($this->toArray(), JSON_THROW_ON_ERROR);
    }

    /**
     * Create a DiscoveryProfile from JSON
     */
    public static function fromJson(string $json): self
    {
        $data = json_decode($json, true, 512, JSON_THROW_ON_ERROR);
        return self::fromArray($data);
    }
}
