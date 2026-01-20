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

require_once __DIR__ . '/../vendor/autoload.php';

use UCP\Models\Capability;
use UCP\Models\DiscoveryProfile;

// Example 1: Create a UCP Capability
echo "=== Example 1: Create a UCP Capability ===\n";

$checkoutCapability = new Capability(
    name: 'dev.ucp.shopping.checkout',
    version: '2026-01-01',
    spec: 'https://ucp.dev/specification/capabilities/checkout',
    schema: 'https://ucp.dev/schemas/shopping/checkout.json',
    config: [
        'supported_payment_methods' => ['card', 'paypal'],
        'supports_guest_checkout' => true,
    ]
);

echo "Capability Name: {$checkoutCapability->name}\n";
echo "Capability Version: {$checkoutCapability->version}\n";
echo "Is Extension: " . ($checkoutCapability->isExtension() ? 'Yes' : 'No') . "\n";
echo "\n";

// Example 2: Create a UCP Extension
echo "=== Example 2: Create a UCP Extension ===\n";

$discountExtension = new Capability(
    name: 'dev.ucp.shopping.discount',
    version: '2026-01-01',
    extends: 'dev.ucp.shopping.checkout',
    spec: 'https://ucp.dev/specification/extensions/discount',
    schema: 'https://ucp.dev/schemas/shopping/discount.json'
);

echo "Extension Name: {$discountExtension->name}\n";
echo "Extends: {$discountExtension->extends}\n";
echo "Is Extension: " . ($discountExtension->isExtension() ? 'Yes' : 'No') . "\n";
echo "\n";

// Example 3: Create a Discovery Profile
echo "=== Example 3: Create a Discovery Profile ===\n";

$discoveryProfile = new DiscoveryProfile(
    version: '2026-01-01',
    services: [
        'dev.ucp.shopping' => [
            'transport' => 'rest',
            'endpoint' => 'https://example.com/ucp/shopping',
        ],
    ],
    capabilities: [
        $checkoutCapability,
        $discountExtension,
    ]
);

echo "UCP Version: {$discoveryProfile->version}\n";
echo "Number of Services: " . count($discoveryProfile->services) . "\n";
echo "Number of Capabilities: " . count($discoveryProfile->capabilities) . "\n";
echo "\n";

// Example 4: Convert to/from JSON
echo "=== Example 4: JSON Serialization ===\n";

$json = $discoveryProfile->toJson();
echo "Discovery Profile as JSON:\n";
echo json_encode(json_decode($json), JSON_PRETTY_PRINT) . "\n";
echo "\n";

// Example 5: Parse from JSON
echo "=== Example 5: Parse from JSON ===\n";

$parsedProfile = DiscoveryProfile::fromJson($json);
echo "Parsed UCP Version: {$parsedProfile->version}\n";
echo "Parsed Capabilities Count: " . count($parsedProfile->capabilities) . "\n";
echo "\n";

// Example 6: Convert to Array
echo "=== Example 6: Array Conversion ===\n";

$capabilityArray = $checkoutCapability->toArray();
echo "Capability as Array:\n";
print_r($capabilityArray);
