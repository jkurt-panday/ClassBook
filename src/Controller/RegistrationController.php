<?php

namespace App\Controller;

use App\Entity\Teachers;
use App\Entity\Students;
use App\Entity\Parents;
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

            // Create profile entity based on role
            switch ($selectedRole) {
                case 'ROLE_TEACHER':
                    $profile = new Teachers();
                    $profile->setName($user->getUsername()); // Use username as initial name
                    $profile->setEmail($user->getUsername() . '@example.com'); // Default email
                    $profile->setPassword($hashedPassword); // Store hashed password in profile too
                    $profile->setUser($user);
                    $entityManager->persist($profile);
                    break;

                case 'ROLE_STUDENT':
                    $profile = new Students();
                    $profile->setName($user->getUsername()); // Use username as initial name
                    $profile->setEmail($user->getUsername() . '@example.com'); // Default email
                    $profile->setPassword($hashedPassword); // Store hashed password
                    $profile->setAge(0); // Will be updated later
                    $profile->setGradeLevel(1); // Default grade
                    $profile->setUser($user);
                    $entityManager->persist($profile);
                    break;

                case 'ROLE_PARENT':
                    $profile = new Parents();
                    $profile->setName($user->getUsername()); // Use username as initial name
                    $profile->setEmail($user->getUsername() . '@example.com'); // Default email
                    $profile->setContactNumber('+12345678901'); // Default contact
                    $profile->setPassword($hashedPassword); // Store hashed password in profile too
                    $profile->setUser($user);
                    $entityManager->persist($profile);
                    break;
            }

            $entityManager->persist($user);
            $entityManager->flush();

            // Add success message
            $this->addFlash('success', 'Account created successfully! You can now log in.');

            return $this->redirectToRoute('app_login');
        }
        

        return $this->render('registration/register.html.twig', [
            'registrationForm' => $form,
        ]);
    }
}
