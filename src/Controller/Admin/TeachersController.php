<?php

namespace App\Controller\Admin;

use App\Entity\Teachers;
use App\Entity\User;
use App\Form\TeachersType;
use App\Repository\TeachersRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\PasswordHasher\Hasher\UserPasswordHasherInterface;
use App\Service\ActivityLogger;

#[Route('/admin/teachers')]
final class TeachersController extends AbstractController
{
    #[Route(name: 'app_teachers_index', methods: ['GET'])]
    public function index(TeachersRepository $teachersRepository): Response
    {
        return $this->render('admin/teachers/index.html.twig', [
            'teachers' => $teachersRepository->findAll(),
        ]);
    }

    #[Route('/new', name: 'app_teachers_new', methods: ['GET', 'POST'])]
    public function new(Request $request, EntityManagerInterface $entityManager, UserPasswordHasherInterface $userPasswordHasher, ActivityLogger $activitylogger): Response
    {
        $teacher = new Teachers();
        $form = $this->createForm(TeachersType::class, $teacher);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            // Create a User account for the teacher
            $user = new User();
            $username = strtolower(str_replace(' ', '', $teacher->getName())); // Convert name to username
            $user->setUsername($username);
            $user->setRoles(['ROLE_TEACHER']);

            // Hash a default password (teacher can change it later)
            $hashedPassword = $userPasswordHasher->hashPassword($user, 'password123'); // Default password
            $user->setPassword($hashedPassword);

            // Store hashed password in teacher profile too
            $teacher->setPassword($hashedPassword);

            // Link the user to the teacher
            $teacher->setUser($user);

            $entityManager->persist($user);
            $entityManager->persist($teacher);
            $entityManager->flush();

            $activitylogger->log(
                'Created teacher',
                'Teacher ID: ' . $teacher->getId()
            );

            $this->addFlash('success', sprintf('Teacher "%s" created successfully! Login credentials: Username: %s, Password: password123',
                $teacher->getName(), $username));

            return $this->redirectToRoute('app_teachers_index', [], Response::HTTP_SEE_OTHER);
        }

        return $this->render('admin/teachers/new.html.twig', [
            'teacher' => $teacher,
            'form' => $form,
        ]);
    }

    #[Route('/{id}', name: 'app_teachers_show', methods: ['GET'])]
    public function show(Teachers $teacher): Response
    {
        return $this->render('admin/teachers/show.html.twig', [
            'teacher' => $teacher,
        ]);
    }

    #[Route('/{id}/edit', name: 'app_teachers_edit', methods: ['GET', 'POST'])]
    public function edit(Request $request, Teachers $teacher, EntityManagerInterface $entityManager, ActivityLogger $activitylogger): Response
    {
        $form = $this->createForm(TeachersType::class, $teacher);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $entityManager->flush();

            $activitylogger->log(
                'Updated teacher',
                'Teacher ID: ' . $teacher->getId()
            );

            return $this->redirectToRoute('app_teachers_index', [], Response::HTTP_SEE_OTHER);
        }

        return $this->render('admin/teachers/edit.html.twig', [
            'teacher' => $teacher,
            'form' => $form,
        ]);
    }

    #[Route('/{id}', name: 'app_teachers_delete', methods: ['POST'])]
    public function delete(Request $request, Teachers $teacher, EntityManagerInterface $entityManager, ActivityLogger $activitylogger): Response
    {
        if ($this->isCsrfTokenValid('delete'.$teacher->getId(), $request->getPayload()->getString('_token'))) {
            // Check if teacher has assigned classes
            $assignedClasses = $entityManager->getRepository(\App\Entity\Classes::class)->findBy(['assigned_teacher' => $teacher]);

            if (count($assignedClasses) > 0) {
                // Unassign teacher from all classes before deletion
                foreach ($assignedClasses as $class) {
                    $class->setAssignedTeacher(null);
                }
                $entityManager->flush();
                
                $activitylogger->log(
                    'Deleted teacher',
                    'Teacher ID: ' . $teacher->getId()
                );

                $this->addFlash('warning', sprintf('Teacher "%s" was unassigned from %d class(es) before deletion.',
                    $teacher->getName(), count($assignedClasses)));
            }

            // Check if teacher has created announcements
            $createdAnnouncements = $entityManager->getRepository(\App\Entity\Announcement::class)->findBy(['created_by' => $teacher]);

            if (count($createdAnnouncements) > 0) {
                // Delete all announcements created by this teacher
                foreach ($createdAnnouncements as $announcement) {
                    $entityManager->remove($announcement);
                }
                $entityManager->flush();

                $this->addFlash('warning', sprintf('Deleted %d announcement(s) created by teacher "%s" before deletion.',
                    count($createdAnnouncements), $teacher->getName()));
            }

            // Handle user account if it exists
            if ($teacher->getUser()) {
                // Keep user account but remove teacher reference (better for data integrity)
                $this->addFlash('info', sprintf('User account "%s" still exists but teacher profile was removed.',
                    $teacher->getUser()->getUsername()));
            }

            $entityManager->remove($teacher);
            $entityManager->flush();

            $this->addFlash('success', sprintf('Teacher "%s" has been deleted successfully.', $teacher->getName()));
        }

        return $this->redirectToRoute('app_teachers_index', [], Response::HTTP_SEE_OTHER);
    }

    #[Route('/{id}/create-user', name: 'app_teachers_create_user', methods: ['POST'])]
    public function createUserAccount(
        Teachers $teacher,
        EntityManagerInterface $entityManager,
        UserPasswordHasherInterface $userPasswordHasher
    ): Response {
        // Check if teacher already has a user account
        if ($teacher->getUser()) {
            $this->addFlash('warning', 'Teacher already has a user account.');
            return $this->redirectToRoute('app_teachers_index');
        }

        // Create a User account for the teacher
        $user = new User();
        $username = strtolower(str_replace(' ', '', $teacher->getName())); // Convert name to username
        $user->setUsername($username);
        $user->setRoles(['ROLE_TEACHER']);

        // Hash a default password
        $hashedPassword = $userPasswordHasher->hashPassword($user, 'password123');
        $user->setPassword($hashedPassword);

        // Link the user to the teacher
        $teacher->setUser($user);

        $entityManager->persist($user);
        $entityManager->flush();

        $this->addFlash('success', sprintf('User account created for "%s"! Login credentials: Username: %s, Password: password123',
            $teacher->getName(), $username));

        return $this->redirectToRoute('app_teachers_index');
    }
}
