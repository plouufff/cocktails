<?php

declare(strict_types=1);

namespace App\Tests\DataFixtures;

use App\Entity\Cocktail;
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Bundle\FixturesBundle\FixtureGroupInterface;
use Doctrine\Persistence\ObjectManager;

class CocktailFixtures extends Fixture implements FixtureGroupInterface
{
    public static function getGroups(): array
    {
        return ['test'];
    }

    public function load(ObjectManager $manager): void
    {
        $collins = new Cocktail()->setName('collins')->setRecipeSteps(['collins-recipe-step1', 'collins-recipe-step2']);
        $caipirinha = new Cocktail()->setName('caïpirinha')->setRecipeSteps(['caïpirinha-recipe-step1', 'caïpirinha-recipe-step2']);
        $londonMule = new Cocktail()->setName('london mule')->setRecipeSteps(['london-mule-recipe-step1', 'london-mule-recipe-step2']);
        $moscowMule = new Cocktail()->setName('moscow mule')->setRecipeSteps(['moscow-mule-recipe-step1', 'moscow-mule-recipe-step2'])->addVariant($londonMule);

        $cocktails = [$collins, $caipirinha, $londonMule, $moscowMule];

        foreach ($cocktails as $cocktail) {
            $manager->persist($cocktail);
        }
        $manager->flush();
    }
}
