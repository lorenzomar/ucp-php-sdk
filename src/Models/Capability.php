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
 * UCP Capability
 * 
 * Schema for UCP capabilities and extensions. Extensions are capabilities with an 'extends' field.
 * Uses reverse-domain naming for governance.
 */
class Capability
{
    /**
     * @param string $name Stable capability identifier in reverse-domain notation
     * @param string $version Capability version in YYYY-MM-DD format
     * @param string|null $spec URL to human-readable specification document
     * @param string|null $schema URL to JSON Schema for this capability's payload
     * @param string|null $extends Parent capability this extends (for extensions)
     * @param array<string, mixed>|null $config Capability-specific configuration
     */
    public function __construct(
        public readonly string $name,
        public readonly string $version,
        public readonly ?string $spec = null,
        public readonly ?string $schema = null,
        public readonly ?string $extends = null,
        public readonly ?array $config = null
    ) {
    }

    /**
     * Create a Capability from an array
     */
    public static function fromArray(array $data): self
    {
        return new self(
            name: $data['name'],
            version: $data['version'],
            spec: $data['spec'] ?? null,
            schema: $data['schema'] ?? null,
            extends: $data['extends'] ?? null,
            config: $data['config'] ?? null
        );
    }

    /**
     * Convert the Capability to an array
     */
    public function toArray(): array
    {
        $result = [
            'name' => $this->name,
            'version' => $this->version,
        ];

        if ($this->spec !== null) {
            $result['spec'] = $this->spec;
        }

        if ($this->schema !== null) {
            $result['schema'] = $this->schema;
        }

        if ($this->extends !== null) {
            $result['extends'] = $this->extends;
        }

        if ($this->config !== null) {
            $result['config'] = $this->config;
        }

        return $result;
    }

    /**
     * Check if this is an extension (has an extends field)
     */
    public function isExtension(): bool
    {
        return $this->extends !== null;
    }
}
