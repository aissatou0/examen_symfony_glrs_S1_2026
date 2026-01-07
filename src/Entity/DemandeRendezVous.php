<?php

namespace App\Entity;

use App\Repository\DemandeRendezVousRepository;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: DemandeRendezVousRepository::class)]
#[ORM\Table(name: 'demandes_rendez_vous')]
class DemandeRendezVous
{
    public const STATUT_EN_ATTENTE = 'EN_ATTENTE';
    public const STATUT_CONFIRME = 'CONFIRME';
    public const STATUT_REFUSE = 'REFUSE';

    public const TYPE_PRESTATION = 'PRESTATION';
    public const TYPE_CONSULTATION = 'CONSULTATION';

    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\ManyToOne(targetEntity: Patient::class)]
    #[ORM\JoinColumn(nullable: false, onDelete: 'CASCADE')]
    private ?Patient $patient = null;

    #[ORM\Column(length: 30)]
    private string $typeRdv = self::TYPE_PRESTATION;

    #[ORM\Column(type: 'datetime_immutable')]
    private \DateTimeImmutable $dateRdv;

    #[ORM\Column(length: 30)]
    private string $statut = self::STATUT_EN_ATTENTE;

    #[ORM\Column(length: 150, nullable: true)]
    private ?string $specialiste = null;

    #[ORM\Column(type: 'datetime_immutable')]
    private \DateTimeImmutable $createdAt;

    public function __construct()
    {
        $this->createdAt = new \DateTimeImmutable();
        $this->dateRdv = (new \DateTimeImmutable())->modify('+1 day');
    }

    public function getId(): ?int { return $this->id; }

    public function getPatient(): ?Patient { return $this->patient; }
    public function setPatient(Patient $patient): self { $this->patient = $patient; return $this; }

    public function getTypeRdv(): string { return $this->typeRdv; }
    public function setTypeRdv(string $typeRdv): self { $this->typeRdv = $typeRdv; return $this; }

    public function getDateRdv(): \DateTimeImmutable { return $this->dateRdv; }
    public function setDateRdv(\DateTimeImmutable $dateRdv): self { $this->dateRdv = $dateRdv; return $this; }

    public function getStatut(): string { return $this->statut; }
    public function setStatut(string $statut): self { $this->statut = $statut; return $this; }

    public function getSpecialiste(): ?string { return $this->specialiste; }
    public function setSpecialiste(?string $specialiste): self { $this->specialiste = $specialiste; return $this; }

    public function getCreatedAt(): \DateTimeImmutable { return $this->createdAt; }
}
