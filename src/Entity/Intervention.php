<?php

namespace App\Entity;

use App\Repository\InterventionRepository;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: InterventionRepository::class)]
class Intervention
{
    #[ORM\Id, ORM\GeneratedValue, ORM\Column]
    private ?int $id = null;

    #[ORM\Column(length: 255)]
    private ?string $description = null;

    #[ORM\Column(length: 20)]
    private string $statut;

    #[ORM\Column]
    private \DateTimeImmutable $dateDepot;

    #[ORM\ManyToOne(inversedBy: 'interventions')]
    #[ORM\JoinColumn(nullable: false)]
    private ?Machine $machine = null;

    #[ORM\ManyToMany(targetEntity: Piece::class, inversedBy: 'interventions')]
    private Collection $pieces;

    public function __construct()
    {
        $this->statut = 'recu';
        $this->dateDepot = new \DateTimeImmutable('today');
        $this->pieces = new ArrayCollection();
    }

    public function getId(): ?int { return $this->id; }
    public function getDescription(): ?string { return $this->description; }
    public function setDescription(string $description): static { $this->description = $description; return $this; }
    public function getStatut(): string { return $this->statut; }
    public function setStatut(string $statut): static { $this->statut = $statut; return $this; }
    public function getDateDepot(): \DateTimeImmutable { return $this->dateDepot; }
    public function setDateDepot(\DateTimeImmutable $dateDepot): static { $this->dateDepot = $dateDepot; return $this; }
    public function getMachine(): ?Machine { return $this->machine; }
    public function setMachine(?Machine $machine): static
    {
        if ($this->machine === $machine) {
            return $this;
        }

        $previousMachine = $this->machine;
        $this->machine = $machine;
        $previousMachine?->removeIntervention($this);
        $machine?->addIntervention($this);

        return $this;
    }

    public function getPieces(): Collection { return $this->pieces; }

    public function addPiece(Piece $piece): static
    {
        if (!$this->pieces->contains($piece)) {
            $this->pieces->add($piece);
            $piece->addIntervention($this);
        }

        return $this;
    }

    public function removePiece(Piece $piece): static
    {
        if ($this->pieces->removeElement($piece)) {
            $piece->removeIntervention($this);
        }

        return $this;
    }
}
