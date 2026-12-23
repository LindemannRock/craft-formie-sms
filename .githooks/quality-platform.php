<?php
/**
 * PHPStan compatibility check for repeatable attributes.
 *
 * @copyright Copyright (c) 2026 LindemannRock
 */

declare(strict_types=1);

#[Attribute(Attribute::TARGET_CLASS | Attribute::IS_REPEATABLE)]
final class ProbeAttribute
{
}

#[ProbeAttribute]
#[ProbeAttribute]
final class QualityPlatformProbe
{
}
