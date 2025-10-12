<?php

namespace App\Entity;

use App\Repository\MedicalActRepository;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: MedicalActRepository::class)]
class MedicalAct
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(length: 255)]
    private ?string $label = null;

    #[ORM\Column(length: 10)]
    private ?string $code = null;

    #[ORM\Column]
    private ?float $reimbursementBase = null;

    #[ORM\Column]
    private ?float $reimbursementRate = null;

    #[ORM\ManyToOne(targetEntity: Category::class, inversedBy: 'medicalActs')]
    #[ORM\JoinColumn(nullable: true, onDelete: "SET NULL")]
    private ?Category $category = null;

    #[ORM\ManyToOne(targetEntity: Subcategory::class, inversedBy: 'medicalActs')]
    #[ORM\JoinColumn(nullable: true, onDelete: "SET NULL")]
    private ?Subcategory $subcategory = null;

    public function getId(): ?int { return $this->id; }

    public function getLabel(): ?string { return $this->label; }

    public function setLabel(string $label): static
    {
        $this->label = $label;
        return $this;
    }

    public function getCode(): ?string { return $this->code; }

    public function setCode(string $code): static
    {
        $this->code = $code;
        return $this;
    }

    public function getReimbursementBase(): ?float { return $this->reimbursementBase; }

    public function setReimbursementBase(float $value): static
    {
        $this->reimbursementBase = $value;
        return $this;
    }

    public function getReimbursementRate(): ?float { return $this->reimbursementRate; }

    public function setReimbursementRate(float $value): static
    {
        $this->reimbursementRate = $value;
        return $this;
    }

    public function getCategory(): ?Category { return $this->category; }

    public function setCategory(?Category $category): static
    {
        $this->category = $category;
        return $this;
    }

    public function getSubcategory(): ?Subcategory { return $this->subcategory; }

    public function setSubcategory(?Subcategory $subcategory): static
    {
        $this->subcategory = $subcategory;
        return $this;
    }

    public function getCategoryId(): ?int
    {
        return $this->category?->getId();
    }

    public function getSubcategoryId(): ?int
    {
        return $this->subcategory?->getId();
    }
}