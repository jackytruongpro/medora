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

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getLabel(): ?string
    {
        return $this->label;
    }

    public function setLabel(string $label): static
    {
        $this->label = $label;

        return $this;
    }

    public function getCode(): ?string
    {
        return $this->code;
    }

    public function setCode(string $code): static
    {
        $this->code = $code;

        return $this;
    }

    public function getReimbursementBase(): ?float
    {
        return $this->reimbursementBase;
    }

    public function setReimbursementBase(float $reimbursementBase): static
    {
        $this->reimbursementBase = $reimbursementBase;

        return $this;
    }

    public function getReimbursementRate(): ?float
    {
        return $this->reimbursementRate;
    }

    public function setReimbursementRate(float $reimbursementRate): static
    {
        $this->reimbursementRate = $reimbursementRate;

        return $this;
    }
}
