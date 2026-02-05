<?php

namespace App\Entity;

use App\Repository\ExamenRepository;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: ExamenRepository::class)]
class Examen
{
   #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(length: 255)]
    private ?string $titre = null;

    #[ORM\Column(type: 'datetime')]
    private ?\DateTimeInterface $date = null;

    #[ORM\Column(type: 'integer')]
    private ?int $duree = null;

    #[ORM\Column(type: 'float', nullable: true)]
    private ?float $note = null;

    // Relation to Cours
    #[ORM\ManyToOne(targetEntity: Cours::class, inversedBy: 'examens')]
    #[ORM\JoinColumn(nullable: false)]
    private ?Cours $cours = null;
}
