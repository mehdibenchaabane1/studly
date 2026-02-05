<?php

namespace App\Entity;

use App\Repository\TacheRepository;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: TacheRepository::class)]
class Tache
{
   #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(length: 255)]
    private ?string $titre = null;

    #[ORM\Column(type: 'text', nullable: true)]
    private ?string $description = null;

    #[ORM\Column(nullable: true)]
    private ?int $repetition = null;

    #[ORM\Column(length: 50)]
    private ?string $statut = 'À faire';

    #[ORM\Column(length: 50)]
    private ?string $difficulte = 'Moyen';

    #[ORM\ManyToOne(targetEntity: Objectif::class, inversedBy: 'taches')]
    #[ORM\JoinColumn(nullable: false)]
    private ?Objectif $objectif = null;

    public function __construct()
    {
        $this->statut = 'À faire';
        $this->difficulte = 'Moyen';
    }
}
