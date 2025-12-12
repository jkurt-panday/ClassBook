<?php

namespace App\Entity;

use App\Repository\TeachersRepository;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: TeachersRepository::class)]
class Teachers
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(length: 75)]
    private ?string $name = null;

    #[ORM\Column(length: 50)]
    private ?string $email = null;

    #[ORM\Column(length: 255)]
    private ?string $password = null;

    #[ORM\OneToOne(targetEntity: User::class)]
    #[ORM\JoinColumn(nullable: true)]
    private ?User $user = null;

    /**
     * @var Collection<int, Classes>
     */
    // Entity Relationship,
    // one teacher can / have multiple classes
    #[ORM\OneToMany(targetEntity: Classes::class, mappedBy: 'assigned_teacher')]
    private Collection $class_handled;

    /**
     * @var Collection<int, Announcement>
     */
    #[ORM\OneToMany(targetEntity: Announcement::class, mappedBy: 'created_by')]
    private Collection $announcements;

    public function __construct()
    {
        $this->class_handled = new ArrayCollection();
        $this->announcements = new ArrayCollection();
    }

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getName(): ?string
    {
        return $this->name;
    }

    public function setName(string $name): static
    {
        $this->name = $name;

        return $this;
    }

    public function getEmail(): ?string
    {
        return $this->email;
    }

    public function setEmail(string $email): static
    {
        $this->email = $email;

        return $this;
    }

    public function getPassword(): ?string
    {
        return $this->password;
    }

    public function setPassword(?string $password): static
    {
        $this->password = $password;

        return $this;
    }

    public function getUser(): ?User
    {
        return $this->user;
    }

    public function setUser(?User $user): static
    {
        $this->user = $user;

        return $this;
    }

    /**
     * @return Collection<int, Classes>
     */
    public function getClassHandled(): Collection
    {
        return $this->class_handled;
    }

    public function addClassHandled(Classes $classHandled): static
    {
        if (!$this->class_handled->contains($classHandled)) {
            $this->class_handled->add($classHandled);
            $classHandled->setAssignedTeacher($this);
        }

        return $this;
    }

    public function removeClassHandled(Classes $classHandled): static
    {
        if ($this->class_handled->removeElement($classHandled)) {
            // set the owning side to null (unless already changed)
            if ($classHandled->getAssignedTeacher() === $this) {
                $classHandled->setAssignedTeacher(null);
            }
        }

        return $this;
    }

    /**
     * @return Collection<int, Announcement>
     */
    public function getAnnouncements(): Collection
    {
        return $this->announcements;
    }

    public function addAnnouncement(Announcement $announcement): static
    {
        if (!$this->announcements->contains($announcement)) {
            $this->announcements->add($announcement);
            $announcement->setCreatedBy($this);
        }

        return $this;
    }

    public function removeAnnouncement(Announcement $announcement): static
    {
        if ($this->announcements->removeElement($announcement)) {
            // set the owning side to null (unless already changed)
            if ($announcement->getCreatedBy() === $this) {
                $announcement->setCreatedBy(null);
            }
        }

        return $this;
    }
}
