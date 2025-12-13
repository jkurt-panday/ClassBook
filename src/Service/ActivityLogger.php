<?php

namespace App\Service;

use App\Entity\ActivityLog;
<<<<<<< HEAD
use App\Entity\User;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Component\HttpFoundation\RequestStack;

class ActivityLogger
{
    private EntityManagerInterface $entityManager;
    private RequestStack $requestStack;

    public function __construct(
        EntityManagerInterface $entityManager,
        RequestStack $requestStack
    ) {
        $this->entityManager = $entityManager;
        $this->requestStack = $requestStack;
    }

    /**
     * Log an activity
     */
    public function log(
        string $action,
        ?string $targetData = null,
        ?User $user = null,
        ?string $ipAddress = null
    ): void {
        $activityLog = new ActivityLog();

        // Set user information
        if ($user) {
            $activityLog->setUser($user);
            $activityLog->setUsername($user->getUserIdentifier());
            $activityLog->setRole(implode(', ', $user->getRoles()));
        }

        // Set action and data
        $activityLog->setAction($action);
        $activityLog->setTargetData($targetData);

        // Set IP address
        if ($ipAddress === null) {
            $request = $this->requestStack->getCurrentRequest();
            if ($request) {
                $ipAddress = $request->getClientIp();
            }
        }
        $activityLog->setIpAddress($ipAddress);

        // Save to database
        $this->entityManager->persist($activityLog);
        $this->entityManager->flush();
    }

    /**
     * Log user login
     */
    public function logLogin(User $user): void
    {
        $this->log(
            'User Login',
            sprintf('User ID: %d, Username: %s', $user->getId(), $user->getUserIdentifier()),
            $user
        );
    }

    /**
     * Log user logout
     */
    public function logLogout(User $user): void
    {
        $this->log(
            'User Logout',
            sprintf('User ID: %d, Username: %s', $user->getId(), $user->getUserIdentifier()),
            $user
        );
    }

    /**
     * Log user registration
     */
    public function logRegistration(User $user): void
    {
        $this->log(
            'User Registration',
            sprintf('User ID: %d, Username: %s, Roles: %s',
                $user->getId(),
                $user->getUserIdentifier(),
                implode(', ', $user->getRoles())
            ),
            $user
        );
    }

    /**
     * Log entity creation
     */
    public function logEntityCreate(string $entityType, $entityId, ?User $user = null): void
    {
        $this->log(
            ucfirst($entityType) . ' Created',
            sprintf('%s ID: %s', ucfirst($entityType), $entityId),
            $user
        );
    }

    /**
     * Log entity update
     */
    public function logEntityUpdate(string $entityType, $entityId, ?User $user = null): void
    {
        $this->log(
            ucfirst($entityType) . ' Updated',
            sprintf('%s ID: %s', ucfirst($entityType), $entityId),
            $user
        );
    }

    /**
     * Log entity deletion
     */
    public function logEntityDelete(string $entityType, $entityId, ?User $user = null): void
    {
        $this->log(
            ucfirst($entityType) . ' Deleted',
            sprintf('%s ID: %s', ucfirst($entityType), $entityId),
            $user
        );
    }

    /**
     * Log password change
     */
    public function logPasswordChange(User $user): void
    {
        $this->log(
            'Password Changed',
            sprintf('User ID: %d, Username: %s', $user->getId(), $user->getUserIdentifier()),
            $user
        );
    }

    /**
     * Log profile update
     */
    public function logProfileUpdate(User $user): void
    {
        $this->log(
            'Profile Updated',
            sprintf('User ID: %d, Username: %s', $user->getId(), $user->getUserIdentifier()),
            $user
        );
    }

    /**
     * Log announcement creation
     */
    public function logAnnouncementCreate($announcementId, ?User $user = null): void
    {
        $this->log(
            'Announcement Created',
            sprintf('Announcement ID: %s', $announcementId),
            $user
        );
    }

    /**
     * Log custom activity
     */
    public function logCustom(string $action, string $description, ?User $user = null): void
    {
        $this->log($action, $description, $user);
=======
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\SecurityBundle\Security;
use Symfony\Component\HttpFoundation\RequestStack;

class ActivityLogger 
{
    private $em;
    private $security;
    private $requestStack;

    public function __construct(
        EntityManagerInterface $em, Security $security, RequestStack $requestStack
    ) {
        $this->em = $em;
        $this->security = $security;
        $this->requestStack = $requestStack;
    }

    public function log(string $action, ?string $setTargetData = null)
    {
        $user = $this->security->getUser();
        $request = $this->requestStack->getCurrentRequest();

        $log = new ActivityLog();
        $log->setAction($action);
        $log->setTargetData($setTargetData);
        $log->setCreatedAt(new DateTime());
        $log->setIpAddress($request?->getClientIp());

        if ($user) {
            $log->setUser($user);
            $log->setUsername($user->getUserIdentifier());
            $log->setRole(implode(',', $user->getRoles()));
        }

        $this->em->persist($log);
        $this->em->flush();
>>>>>>> parent of b88ca9e (added the password for the students)
    }
}