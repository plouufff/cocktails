<?php

declare(strict_types=1);

namespace App\Controller\Admin;

use App\Entity\Cocktail;
use App\Form\CocktailIngredientType;
use EasyCorp\Bundle\EasyAdminBundle\Config\Crud;
use EasyCorp\Bundle\EasyAdminBundle\Controller\AbstractCrudController;
use EasyCorp\Bundle\EasyAdminBundle\Field\ArrayField;
use EasyCorp\Bundle\EasyAdminBundle\Field\AssociationField;
use EasyCorp\Bundle\EasyAdminBundle\Field\CollectionField;
use EasyCorp\Bundle\EasyAdminBundle\Field\DateTimeField;
use EasyCorp\Bundle\EasyAdminBundle\Field\IdField;
use EasyCorp\Bundle\EasyAdminBundle\Field\SlugField;
use EasyCorp\Bundle\EasyAdminBundle\Field\TextField;

/**
 * @extends AbstractCrudController<Cocktail>
 */
class CocktailCrudController extends AbstractCrudController
{
    public static function getEntityFqcn(): string
    {
        return Cocktail::class;
    }

    public function configureCrud(Crud $crud): Crud
    {
        return $crud
            ->setEntityLabelInSingular('cocktails.singular')
            ->setEntityLabelInPlural('cocktails.plural')
        ;
    }

    public function configureFields(string $pageName): iterable
    {
        yield IdField::new('id', 'shared.id')->setDisabled()->hideWhenCreating();
        yield TextField::new('name', 'shared.name');
        yield SlugField::new('slug', 'shared.slug')->setTargetFieldName('name');
        yield AssociationField::new('cocktailIngredients', 'cocktails.ingredients')->onlyOnIndex();
        yield CollectionField::new('cocktailIngredients', 'cocktails.ingredients')
            ->allowAdd()->setEntryType(CocktailIngredientType::class)->hideOnIndex();
        yield ArrayField::new('recipeSteps', 'cocktails.recipe')->hideOnIndex();
        yield AssociationField::new('variants', 'cocktails.variants')
            ->setFormTypeOption('by_reference', false)->hideOnIndex();
        yield DateTimeField::new('createdAt', 'shared.createdAt')
            ->setFormat(DateTimeField::FORMAT_SHORT, DateTimeField::FORMAT_SHORT)->hideOnForm();
        yield DateTimeField::new('updatedAt', 'shared.updatedAt')
            ->setFormat(DateTimeField::FORMAT_SHORT, DateTimeField::FORMAT_SHORT)->hideOnForm();
    }
}
