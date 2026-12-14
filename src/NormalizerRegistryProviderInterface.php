<?php

namespace Paysera\Component\Normalization;

interface NormalizerRegistryProviderInterface
{
    public function getDefaultNormalizerRegistry(): NormalizerRegistryInterface;

    public function getNormalizerRegistryForNormalizationGroup(
        ?string $normalizationGroup = null
    ): NormalizerRegistryInterface;
}
