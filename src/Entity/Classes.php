<?php

namespace App\Entity;

use App\Repository\ClassesRepository;
use Doctrine\ORM\Mapping as ORM;
use Symfony\Component\Validator\Constraints as Assert;  // renaming constraints as "Assert"

#[ORM\Entity(repositoryClass: ClassesRepository::class)]
class Classes
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(length: 50)]
    private ?string $className = null;

    #[ORM\Column]
    // Applying constraints, through limiting the min and max of a number range
    #[Assert\Range(
        min: 1,
        max: 6,
        notInRangeMessage: 'Grade level must be between {{ min }} and {{ max }}',
    )]
    private ?int $gradeLevel = null;

    // Entity Relationship,
    #[ORM\ManyToOne(inversedBy: 'class_handled')]
    private ?Teachers $assigned_teacher = null;

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getClassName(): ?string
    {
        return $this->className;
    }

    public function setClassName(string $className): static
    {
        $this->className = $className;

        return $this;
    }

    public function getGradeLevel(): ?int
    {
        return $this->gradeLevel;
    }

    public function setGradeLevel(int $gradeLevel): static
    {
        $this->gradeLevel = $gradeLevel;

        return $this;
    }

    public function getAssignedTeacher(): ?Teachers
    {
        return $this->assigned_teacher;
    }

    public function setAssignedTeacher(?Teachers $assigned_teacher): static
    {
        $this->assigned_teacher = $assigned_teacher;

        return $this;
    }
}
