<?php

namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Security\Http\Authentication\AuthenticationUtils;

class SecurityController extends AbstractController
{
    #[Route(path: '/login', name: 'app_login')]
    public function login(AuthenticationUtils $authenticationUtils): Response
    {
        // if ($this->getUser()) {
        //     return $this->redirectToRoute('dashboard');
        // }

        // redirect after logged in to respective dashboard
        if ($this->getUser()) {
            $roles = $this->getUser()->getRoles();
        
            if (in_array('ROLE_ADMIN', $roles)) {
                return $this->redirectToRoute('admin_dashboard');
            }
        
            if (in_array('ROLE_TEACHER', $roles)) {
                return $this->redirectToRoute('teacher_dashboard');
            }
        
            if (in_array('ROLE_STUDENT', $roles)) {
                return $this->redirectToRoute('app_student_dashboard');
            }
        
            // default fallback
            // return $this->redirectToRoute('app_dashboard'); 
        }
        

        // get the login error if there is one
        $error = $authenticationUtils->getLastAuthenticationError();
        // last username entered by the user
        $lastUsername = $authenticationUtils->getLastUsername();

        return $this->render('security/login.html.twig', ['last_username' => $lastUsername, 'error' => $error]);
    }

    #[Route(path: '/logout', name: 'app_logout')]
    public function logout(): void
    {
        throw new \LogicException('This method can be blank - it will be intercepted by the logout key on your firewall.');
    }
}
