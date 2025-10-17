<?php

namespace App\Entity;

use App\Repository\UsineBenHamdaRanimRepository;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: UsineBenHamdaRanimRepository::class)]
class UsineBenHamdaRanim
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(length: 255)]
    private ?string $nom = null;

    #[ORM\Column(length: 255)]
    private ?string $nbrtotal = null;

    #[ORM\Column(type: Types::DATE_MUTABLE)]
    private ?\DateTime $DateProduction = null;

    #[ORM\Column]
    private ?bool $statut = null;

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getNom(): ?string
    {
        return $this->nom;
    }

    public function setNom(string $nom): static
    {
        $this->nom = $nom;

        return $this;
    }

    public function getNbrtotal(): ?int
    {
        return $this->nbrtotal;
    }

    public function setNbrtotal(int $nbrtotal): static
    {
        $this->nbrtotal = $nbrtotal;

        return $this;
    }

    public function getDateProduction(): ?\DateTime
    {
        return $this->DateProduction;
    }

    public function setDateProduction(\DateTime $DateProduction): static
    {
        $this->DateProduction = $DateProduction;

        return $this;
    }

    public function isStatut(): ?bool
    {
        return $this->statut;
    }

    public function setStatut(bool $statut): static
    {
        $this->statut = $statut;

        return $this;
    }
}
