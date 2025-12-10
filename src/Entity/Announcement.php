<?php

namespace App\Entity;

use App\Repository\AnnouncementRepository;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: AnnouncementRepository::class)]
#[ORM\HasLifecycleCallbacks]
class Announcement
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(length: 255)]
    private ?string $title = null;

    #[ORM\Column(type: Types::TEXT)]
    private ?string $content = null;

    #[ORM\Column]
    private ?\DateTimeImmutable $created_at = null;

    #[ORM\Column(nullable: true)]
    private ?\DateTimeImmutable $updated_at = null;

    #[ORM\Column(type: Types::BOOLEAN)]
    private ?bool $is_active = true;

    #[ORM\Column(length: 50)]
    private ?string $target_audience = 'all'; // 'all', 'teachers', 'students', 'parents'

    #[ORM\ManyToOne(inversedBy: 'announcements')]
    #[ORM\JoinColumn(nullable: false)]
    private ?Teachers $created_by = null;

    public function __construct()
    {
        $this->created_at = new \DateTimeImmutable();
        $this->is_active = true;
    }

    #[ORM\PreUpdate]
    public function updateTimestamp(): void
    {
        $this->updated_at = new \DateTimeImmutable();
    }

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getTitle(): ?string
    {
        return $this->title;
    }

    public function setTitle(string $title): static
    {
        $this->title = $title;

        return $this;
    }

    public function getContent(): ?string
    {
        return $this->content;
    }

    public function setContent(string $content): static
    {
        $this->content = $content;

        return $this;
    }

    public function getCreatedAt(): ?\DateTimeImmutable
    {
        return $this->created_at;
    }

    public function setCreatedAt(\DateTimeImmutable $created_at): static
    {
        $this->created_at = $created_at;

        return $this;
    }

    public function getUpdatedAt(): ?\DateTimeImmutable
    {
        return $this->updated_at;
    }

    public function setUpdatedAt(?\DateTimeImmutable $updated_at): static
    {
        $this->updated_at = $updated_at;

        return $this;
    }

    public function isActive(): ?bool
    {
        return $this->is_active;
    }

    public function setIsActive(bool $is_active): static
    {
        $this->is_active = $is_active;

        return $this;
    }

    public function getTargetAudience(): ?string
    {
        return $this->target_audience;
    }

    public function setTargetAudience(string $target_audience): static
    {
        $this->target_audience = $target_audience;

        return $this;
    }

    public function getCreatedBy(): ?Teachers
    {
        return $this->created_by;
    }

    public function setCreatedBy(?Teachers $created_by): static
    {
        $this->created_by = $created_by;

        return $this;
    }

    public function getTargetAudienceLabel(): string
    {
        return match($this->target_audience) {
            'teachers' => 'Teachers Only',
            'students' => 'Students Only',
            'parents' => 'Parents Only',
            'all' => 'Everyone',
            default => 'Everyone'
        };
    }
}
