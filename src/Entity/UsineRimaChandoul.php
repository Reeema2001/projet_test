<?php

namespace App\Entity;

use App\Repository\UsineRimaChandoulRepository;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: UsineRimaChandoulRepository::class)]
#[ORM\Table(name: 'usinerimachandoul')]
class UsineRimaChandoul
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column(name: "id", type: "integer")]
    private ?int $id = null;

    #[ORM\Column(name: "nom", length: 100, type: "string")]
    private ?string $nom = null;

    #[ORM\Column(name: "nbMateriel", type: "integer")]
    private ?int $nbMateriel = null;

    #[ORM\Column(name: "dateProduction", type: "date")]
    private ?\DateTimeInterface $dateProduction = null;

    #[ORM\Column(name: "statut", type: "boolean")]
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

    public function getNbMateriel(): ?int
    {
        return $this->nbMateriel;
    }

    public function setNbMateriel(int $nbMateriel): static
    {
        $this->nbMateriel = $nbMateriel;

        return $this;
    }

    public function getDateProduction(): ?\DateTimeInterface
    {
        return $this->dateProduction;
    }

    public function setDateProduction(\DateTimeInterface $dateProduction): static
    {
        $this->dateProduction = $dateProduction;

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

    public function __toString(): string
    {
        return $this->nom . ' (ID: ' . $this->id . ')';
    }
}
