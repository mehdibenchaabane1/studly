<?php

namespace App\Entity;

use App\Repository\CoursRepository;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: CoursRepository::class)]
class Cours
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(length: 255)]
    private ?string $nom = null;

    #[ORM\Column(length: 50)]
    private ?string $reference = null;

    #[ORM\Column(length: 255, nullable: true)]
    private ?string $lien_cours = null;

    #[ORM\Column(length: 255)]
    private ?string $enseignant_email = null;

    #[ORM\Column(length: 50)]
    private ?string $semestre = null;

    #[ORM\Column(length: 50)]
    private ?string $type = null;

    #[ORM\Column(length: 50)]
    private ?string $difficulte = null;

    #[ORM\Column(type: 'float')]
    private ?float $coefficient = null;

    #[ORM\Column(type: 'integer')]
    private ?int $duree = null;

    #[ORM\Column(length: 50)]
    private ?string $etat = null;

    #[ORM\Column(type: 'text', nullable: true)]
    private ?string $commentaires = null;

    // Relations
    #[ORM\OneToMany(mappedBy: "cours", targetEntity: Activite::class)]
    private Collection $activites;

    #[ORM\OneToMany(mappedBy: "cours", targetEntity: Examen::class)]
    private Collection $examens;

    public function __construct() {
        $this->activites = new ArrayCollection();
        $this->examens = new ArrayCollection();
    }
}
