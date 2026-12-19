<?php

namespace App\Entity;

use App\Repository\MachineRepository;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: MachineRepository::class)]
class Machine
{
    #[ORM\Id, ORM\GeneratedValue, ORM\Column]
    private ?int $id = null;

    #[ORM\Column(length: 20, unique: true)]
    private ?string $serie = null;

    #[ORM\Column(length: 100)]
    private ?string $marque = null;

    #[ORM\ManyToOne(inversedBy: 'machines')]
    #[ORM\JoinColumn(nullable: false)]
    private ?Personne $personne = null;

    #[ORM\OneToMany(targetEntity: Intervention::class, mappedBy: 'machine')]
    private Collection $interventions;

    public function __construct()
    {
        $this->interventions = new ArrayCollection();
    }

    public function getId(): ?int { return $this->id; }
    public function getSerie(): ?string { return $this->serie; }
    public function setSerie(string $serie): static { $this->serie = $serie; return $this; }
    public function getMarque(): ?string { return $this->marque; }
    public function setMarque(string $marque): static { $this->marque = $marque; return $this; }
    public function getPersonne(): ?Personne { return $this->personne; }
    public function setPersonne(?Personne $personne): static
    {
        if ($this->personne === $personne) {
            return $this;
        }

        $previousPersonne = $this->personne;
        $this->personne = $personne;
        $previousPersonne?->removeMachine($this);
        $personne?->addMachine($this);

        return $this;
    }

    public function getInterventions(): Collection { return $this->interventions; }

    public function addIntervention(Intervention $intervention): static
    {
        if (!$this->interventions->contains($intervention)) {
            $this->interventions->add($intervention);
        }

        if ($intervention->getMachine() !== $this) {
            $intervention->setMachine($this);
        }

        return $this;
    }

    public function removeIntervention(Intervention $intervention): static
    {
        if ($this->interventions->removeElement($intervention) && $intervention->getMachine() === $this) {
            $intervention->setMachine(null);
        }

        return $this;
    }
}
