<?php

namespace App\Controller;

use App\Entity\User;
use App\Form\RegistrationFormType;
use App\Security\LogInAuthenticator;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Bundle\SecurityBundle\Security;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\PasswordHasher\Hasher\UserPasswordHasherInterface;
use Symfony\Component\Routing\Attribute\Route;

class RegistrationController extends AbstractController
{
    #[Route('/register', name: 'app_register')]
    public function register(Request $request, UserPasswordHasherInterface $userPasswordHasher, Security $security, EntityManagerInterface $entityManager): Response
    {
        // to prevent from going to /register when logged in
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
    
            // optional fallback
            // return $this->redirectToRoute('app_dashboard');
        }

        $user = new User();
        $form = $this->createForm(RegistrationFormType::class, $user);
        $form->handleRequest($request);

        // if ($form->isSubmitted() && $form->isValid()) {
        //     /** @var string $plainPassword */
        //     $plainPassword = $form->get('plainPassword')->getData();

        //     // encode the plain password
        //     $user->setPassword($userPasswordHasher->hashPassword($user, $plainPassword));

        //     $entityManager->persist($user);
        //     $entityManager->flush();

        //     // do anything else you need here, like send an email

        //     return $security->login($user, LogInAuthenticator::class, 'main');
        // }

        if ($form->isSubmitted() && $form->isValid()) {

            /** @var User $user */
            $user = $form->getData();
        
            // hash the password
            $hashedPassword = $userPasswordHasher->hashPassword(
                $user,
                $form->get('plainPassword')->getData()
            );
            $user->setPassword($hashedPassword);
        
            // set the selected role manually (wrap it in an array)
            $selectedRole = $form->get('roles')->getData();
            $user->setRoles([$selectedRole]);
        
            $entityManager->persist($user);
            $entityManager->flush();
        
            return $this->redirectToRoute('app_login');
        }
        

        return $this->render('registration/register.html.twig', [
            'registrationForm' => $form,
        ]);
    }
}
