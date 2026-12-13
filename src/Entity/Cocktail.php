<?php

declare(strict_types=1);

namespace App\Entity;

use App\Repository\CocktailRepository;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;
use Gedmo\Mapping\Annotation as Gedmo;
use Gedmo\Timestampable\Traits\TimestampableEntity;
use Symfony\Bridge\Doctrine\Validator\Constraints\UniqueEntity;

#[ORM\Entity(repositoryClass: CocktailRepository::class)]
#[UniqueEntity('slug')]
class Cocktail
{
    use TimestampableEntity;

    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column(type: Types::INTEGER)]
    private ?int $id;

    #[ORM\Column(type: Types::STRING, length: 255)]
    private ?string $name;

    #[ORM\Column(type: Types::STRING, length: 255, unique: true)]
    #[Gedmo\Slug(fields: ['name'])]
    private ?string $slug = null;

    #[ORM\Column(type: Types::JSON)]
    private array $recipeSteps = [];

    #[ORM\OneToMany(targetEntity: CocktailIngredient::class, mappedBy: 'cocktail', orphanRemoval: true, cascade: ['persist'])]
    private Collection $cocktailIngredients;

    /**
     * @var Collection<int, self>
     */
    #[ORM\ManyToMany(targetEntity: self::class)]
    #[ORM\JoinTable(name: 'cocktail_variant')]
    #[ORM\JoinColumn(name: 'cocktail_id', referencedColumnName: 'id')]
    #[ORM\InverseJoinColumn(name: 'variant_id', referencedColumnName: 'id')]
    private Collection $variants;

    public function __toString(): string
    {
        return $this->name;
    }

    public function __construct()
    {
        $this->cocktailIngredients = new ArrayCollection();
        $this->variants = new ArrayCollection();
    }

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getName(): ?string
    {
        return $this->name;
    }

    public function setName(string $name): self
    {
        $this->name = $name;

        return $this;
    }

    public function getSlug(): ?string
    {
        return $this->slug;
    }

    public function setSlug(string $slug): self
    {
        $this->slug = $slug;

        return $this;
    }

    public function getRecipeSteps(): array
    {
        return $this->recipeSteps;
    }

    public function setRecipeSteps(array $recipeSteps): self
    {
        $this->recipeSteps = $recipeSteps;

        return $this;
    }

    public function getCocktailIngredients(): Collection
    {
        return $this->cocktailIngredients;
    }

    public function addCocktailIngredient(CocktailIngredient $cocktailIngredient): self
    {
        if (!$this->cocktailIngredients->contains($cocktailIngredient)) {
            $this->cocktailIngredients[] = $cocktailIngredient;
            $cocktailIngredient->setCocktail($this);
        }

        return $this;
    }

    public function removeCocktailIngredient(CocktailIngredient $cocktailIngredient): self
    {
        if ($this->cocktailIngredients->removeElement($cocktailIngredient)) {
            // set the owning side to null (unless already changed)
            if ($cocktailIngredient->getCocktail() === $this) {
                $cocktailIngredient->setCocktail(null);
            }
        }

        return $this;
    }

    /**
     * @return Collection<int, self>
     */
    public function getVariants(): Collection
    {
        return $this->variants;
    }

    public function addVariant(self $variant): static
    {
        if (!$this->variants->contains($variant)) {
            $this->variants->add($variant);
            $variant->variants->add($this);
        }

        return $this;
    }

    public function removeVariant(self $variant): static
    {
        if ($this->variants->removeElement($variant)) {
            $variant->variants->removeElement($this);
        }

        return $this;
    }
}
