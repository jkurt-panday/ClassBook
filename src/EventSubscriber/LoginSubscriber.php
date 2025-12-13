<?php

namespace App\EventSubscriber;

use App\Entity\User;
use App\Service\ActivityLogger;
use Symfony\Component\EventDispatcher\EventSubscriberInterface;
use Symfony\Component\Security\Http\Event\LoginSuccessEvent;
use Symfony\Component\Security\Http\Event\LogoutEvent;

class LoginSubscriber implements EventSubscriberInterface
{
<<<<<<< HEAD
    private ActivityLogger $activitylogger;

    public function __construct(ActivityLogger $activitylogger)
    {
        $this->activitylogger = $activitylogger;
=======
    private ActivityLogger $activityLogger;
<<<<<<< HEAD

=======
    
>>>>>>> parent of b88ca9e (added the password for the students)
    public function __construct(ActivityLogger $activityLogger)
    {
        $this->activityLogger = $activityLogger;
>>>>>>> parent of b7b8ddc (added the activitylogger service, add the log() to admin crud functions)
    }

    public function onLoginSuccessEvent(LoginSuccessEvent $event): void
    {
        $user = $event->getUser();
        if ($user instanceof User) {
<<<<<<< HEAD
            $this->activitylogger->log(
                'User Login',
                'User ID: ' . $user->getId() . ', Username: ' . $user->getUserIdentifier()
            );
=======
<<<<<<< HEAD
            $this->activityLogger->logLogin($user);
=======
            $this->activityLogger->log(
                'User Login',
                'User ID: ' . $user->getId() . ', Username: ' . $user->getUserIdentifier()
            );
>>>>>>> parent of b88ca9e (added the password for the students)
>>>>>>> parent of b7b8ddc (added the activitylogger service, add the log() to admin crud functions)
        }
    }

    public function onLogout(LogoutEvent $event)
    {
<<<<<<< HEAD
        $user = $event->getToken()->getUser();
        if ($user instanceof User) {
            $this->activitylogger->log(
                'User Logout',
                'User ID: ' . $user->getId() . ', Username: ' . $user->getUserIdentifier()
            );
        }
    }



=======
<<<<<<< HEAD
        $token = $event->getToken();
        if ($token && $token->getUser() instanceof User) {
            $this->activityLogger->logLogout($token->getUser());
=======
        $user = $event->getToken()->getUser();
        if ($user instanceof User) {
            $this->activityLogger->log(
                'User Logout',
                'User ID: ' . $user->getId() . ', Username: ' . $user->getUserIdentifier()
            );
>>>>>>> parent of b88ca9e (added the password for the students)
        }
    }

>>>>>>> parent of b7b8ddc (added the activitylogger service, add the log() to admin crud functions)
    public static function getSubscribedEvents(): array
    {
        return [
            LoginSuccessEvent::class => 'onLoginSuccessEvent',
            LogoutEvent::class => 'onLogout',
        ];
    }
<<<<<<< HEAD
}
=======
}
>>>>>>> parent of b7b8ddc (added the activitylogger service, add the log() to admin crud functions)
