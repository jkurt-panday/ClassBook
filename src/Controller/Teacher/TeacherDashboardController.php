<?php

namespace App\Controller\Teacher;

use App\Form\ChangePasswordFormType;
use App\Form\TeacherProfileFormType;
use App\Repository\AnnouncementRepository;
use App\Repository\ClassesRepository;
use App\Repository\StudentsRepository;
use App\Repository\TeachersRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\PasswordHasher\Hasher\UserPasswordHasherInterface;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Security\Core\User\PasswordAuthenticatedUserInterface;
use App\Service\ActivityLogger;

// #[Route('/teacher')]
class TeacherDashboardController extends AbstractController
{
    #[Route('/teacher', name: 'teacher_dashboard')]
    public function dashboard(
        ClassesRepository $classesRepository,
        StudentsRepository $studentsRepository,
        AnnouncementRepository $announcementRepository,
        TeachersRepository $teachersRepository,
        EntityManagerInterface $entityManager,
        ActivityLogger $activityLogger
    ): Response {
        // Get the currently authenticated user
        $user = $this->getUser();
        if (!$user) {
            return $this->redirectToRoute('app_login');
        }

        // Find the teacher profile associated with this user
        $teacher = $teachersRepository->findOneBy(['user' => $user]);
        if (!$teacher) {
            // For existing teachers without user relationships, link the first available teacher
            $teacher = $teachersRepository->findOneBy([]);
            if ($teacher) {
                // Link this teacher to the user account
                $teacher->setUser($user);
                $entityManager->flush();
                $this->addFlash('success', 'Your teacher profile has been linked to your account.');
            } else {
                $this->addFlash('error', 'No teacher profiles found. Please contact your administrator.');
                return $this->redirectToRoute('app_dashboard');
            }
        }

        // Get classes assigned to this teacher
        $assignedClasses = $classesRepository->findBy(['assigned_teacher' => $teacher]);

        // Get total students across all classes
        $totalStudents = 0;
        foreach ($assignedClasses as $class) {
            // For now, we'll assume each class has some students
            // In a real implementation, you'd have a many-to-many relationship
            $totalStudents += rand(15, 35); // Mock data
        }

        // Get recent announcements created by this teacher
        $recentAnnouncements = $announcementRepository->findByCreator($teacher->getId());

        // Get active announcements for teachers
        $activeAnnouncements = $announcementRepository->findActiveByAudience('teachers');

        return $this->render('teacher/dashboard.html.twig', [
            'teacher' => $teacher,
            'assignedClasses' => $assignedClasses,
            'totalStudents' => $totalStudents,
            'totalClasses' => count($assignedClasses),
            'recentAnnouncements' => array_slice($recentAnnouncements, 0, 5),
            'activeAnnouncements' => $activeAnnouncements,
        ]);
    }

    #[Route('/profile', name: 'teacher_profile', methods: ['GET', 'POST'])]
    public function profile(
        Request $request,
        TeachersRepository $teachersRepository,
        EntityManagerInterface $entityManager,
        UserPasswordHasherInterface $passwordHasher,
        ActivityLogger $activityLogger
    ): Response {
        // Get the currently authenticated user
        $user = $this->getUser();
        if (!$user) {
            return $this->redirectToRoute('app_login');
        }

        // Find the teacher profile associated with this user
        $teacher = $teachersRepository->findOneBy(['user' => $user]);
        if (!$teacher) {
            // For existing teachers without user relationships, link the first available teacher
            $teacher = $teachersRepository->findOneBy([]);
            if ($teacher) {
                // Link this teacher to the user account
                $teacher->setUser($user);
                $entityManager->flush();
                $this->addFlash('success', 'Your teacher profile has been linked to your account.');
            } else {
                $this->addFlash('error', 'No teacher profiles found. Please contact your administrator.');
                return $this->redirectToRoute('app_dashboard');
            }
        }

        // Create profile edit form
        $profileForm = $this->createForm(TeacherProfileFormType::class, $teacher);
        $profileForm->handleRequest($request);

        // Create password change form
        $passwordForm = $this->createForm(ChangePasswordFormType::class);
        $passwordForm->handleRequest($request);

        // Handle profile update
        if ($profileForm->isSubmitted() && $profileForm->isValid()) {
            $entityManager->flush();

            $activityLogger->log(
                'Updated teacher profile',
                'Profile ID: ' . $teacher->getId()
            );
            $this->addFlash('success', 'Profile updated successfully!');
            return $this->redirectToRoute('teacher_profile'); // Redirect to refresh the page
        }

        // Handle password change
        if ($passwordForm->isSubmitted() && $passwordForm->isValid()) {
            // Get form field values directly
            $currentPassword = $passwordForm->get('currentPassword')->getData();
            $newPassword = $passwordForm->get('newPassword')->get('first')->getData();

            // Verify current password
            if (!$passwordHasher->isPasswordValid($user, $currentPassword)) {
                $this->addFlash('error', 'Current password is incorrect.');
            } else {
                // Hash new password
                $hashedPassword = $passwordHasher->hashPassword($user, $newPassword);

                // Get the user ID and refresh from database
                $userId = $user->getId();
                if (!$userId) {
                    $this->addFlash('error', 'Unable to identify user account.');
                    return $this->redirectToRoute('teacher_profile');
                }

                // Find the user in database
                $dbUser = $entityManager->getRepository(\App\Entity\User::class)->find($userId);
                if (!$dbUser) {
                    $this->addFlash('error', 'User account not found in database.');
                    return $this->redirectToRoute('teacher_profile');
                }

                // Update password in database user entity
                $dbUser->setPassword($hashedPassword);

                // Update password in Teacher entity
                $teacher->setPassword($hashedPassword);

                // Debug: Log password change
                error_log('Password change: User ' . $dbUser->getUsername() . ' new hash starts with: ' . substr($hashedPassword, 0, 10));

                // Persist changes
                $entityManager->persist($dbUser);
                $entityManager->persist($teacher);
                $entityManager->flush();

                $activityLogger->log(
                    'Updated teacher password',
                    'Profile ID: ' . $teacher->getId()
                );

                // Verify the change was saved
                $entityManager->clear(); // Clear cache
                $verifiedUser = $entityManager->getRepository(\App\Entity\User::class)->find($userId);

                if ($passwordHasher->isPasswordValid($verifiedUser, $newPassword)) {
                    error_log('Password verification: SUCCESS - New password saved and verified');
                    $this->addFlash('success', 'Password changed successfully! Please log out and log back in with your new password.');
                    return $this->redirectToRoute('app_logout'); // Force logout
                } else {
                    error_log('Password verification: FAILED - Password not saved correctly');
                    $this->addFlash('error', 'Password change failed. Please try again.');
                    return $this->redirectToRoute('teacher_profile');
                }
            }
        }

        return $this->render('teacher/profile.html.twig', [
            'teacher' => $teacher,
            'profileForm' => $profileForm->createView(),
            'changePasswordForm' => $passwordForm->createView(),
        ]);
    }
}
