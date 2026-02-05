<?php

namespace App\Entity;

use App\Repository\ActionRepository;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: ActionRepository::class)]
class Action
{
 #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(length: 255)]
    private ?string $titre = null;

    #[ORM\Column(type: 'text', nullable: true)]
    private ?string $description = null;

    #[ORM\Column(length: 50)]
    private ?string $type = null;

    #[ORM\Column]
    private ?int $duree = null;

    #[ORM\Column(length: 255, nullable: true)]
    private ?string $lieu = null;

    #[ORM\Column(length: 50)]
    private ?string $etat = 'À faire';

    #[ORM\Column(length: 50)]
    private ?string $priorite = 'Moyenne';

    #[ORM\Column(length: 50)]
    private ?string $difficulte = 'Moyen';

    #[ORM\Column(type: 'datetime', nullable: true)]
    private ?\DateTimeImmutable $date_debut = null;

    #[ORM\Column(type: 'datetime', nullable: true)]
    private ?\DateTimeImmutable $date_fin = null;

    #[ORM\ManyToOne(targetEntity: Utilisateur::class, inversedBy: 'actions')]
    #[ORM\JoinColumn(nullable: false)]
    private ?Utilisateur $utilisateur = null;

    #[ORM\ManyToOne(targetEntity: Motivation::class, inversedBy: 'actions')]
    private ?Motivation $motivation = null;
}
