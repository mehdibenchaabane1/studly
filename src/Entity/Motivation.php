<?php

namespace App\Entity;

use App\Repository\MotivationRepository;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: MotivationRepository::class)]
class Motivation
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column]
    private ?int $niveau = null;

    #[ORM\Column(length: 50)]
    private ?string $emotion = null;

    #[ORM\Column(length: 255, nullable: true)]
    private ?string $recompense = null;

    #[ORM\OneToMany(mappedBy: 'motivation', targetEntity: Action::class)]
    private Collection $actions;

    public function __construct()
    {
        $this->actions = new ArrayCollection();
    }
}
