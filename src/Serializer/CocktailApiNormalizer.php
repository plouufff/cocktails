<?php

declare(strict_types=1);

namespace App\Serializer;

use App\Entity\Cocktail;
use Symfony\Component\Serializer\Normalizer\NormalizerInterface;

class CocktailApiNormalizer implements NormalizerInterface
{
    public function __construct(
        private readonly CocktailIngredientApiNormalizer $cocktailIngredientApiNormalizer,
    ) {
    }

    public function normalize(mixed $data, ?string $format = null, array $context = []): array
    {
        if (!$data instanceof Cocktail) {
            return [];
        }

        $normalizedData = $this->minimalNormalize($data, $format, $context);

        $normalizedData['variants'] = array_map(
            fn ($cocktail) => $this->minimalNormalize($cocktail),
            $data->getVariants()->getValues()
        );

        if (isset($context['groups']) && in_array('cocktail:details', $context['groups'])) {
            $normalizedData['recipeSteps'] = $data->getRecipeSteps();
        }

        return $normalizedData;
    }

    public function supportsNormalization($data, ?string $format = null, array $context = []): bool
    {
        return $data instanceof Cocktail;
    }

    public function getSupportedTypes(?string $format): array
    {
        return [
            Cocktail::class => true,
        ];
    }

    private function minimalNormalize(Cocktail $cocktail, ?string $format = null, array $context = []): array
    {
        $mapIngredient = function ($cocktailIngredient) use ($format, $context): array|string {
            if (isset($context['groups']) && in_array('cocktail:details', $context['groups'])) {
                return $this->cocktailIngredientApiNormalizer->normalize($cocktailIngredient, $format, $context);
            }

            return $cocktailIngredient->getIngredient()->getName();
        };

        return [
            'name' => $cocktail->getName(),
            'slug' => $cocktail->getSlug(),
            'ingredients' => array_map(
                $mapIngredient,
                $cocktail->getCocktailIngredients()->getValues()
            ),
        ];
    }
}
