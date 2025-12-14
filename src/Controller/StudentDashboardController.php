<?php

namespace App\Controller;

use App\Form\StudentProfileFormType;
use App\Form\ChangePasswordFormType;
use App\Repository\AnnouncementRepository;
use App\Repository\StudentsRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\PasswordHasher\Hasher\UserPasswordHasherInterface;
use Symfony\Component\Routing\Annotation\Route;
use App\Service\ActivityLogger;

class StudentDashboardController extends AbstractController
{
    #[Route('/student', name: 'app_student_dashboard')]
    public function index(AnnouncementRepository $announcementRepository): Response
    {
        // Get announcements for students (audience: 'all' or 'students')
        $announcements = $announcementRepository->findActiveByAudience('students');

        return $this->render('student/dashboard.html.twig', [
            'announcements' => $announcements,
        ]);
    }

    #[Route('/student/announcements', name: 'app_student_announcements')]
    public function announcements(AnnouncementRepository $announcementRepository): Response
    {
        // Get announcements for students (audience: 'all' or 'students')
        $announcements = $announcementRepository->findActiveByAudience('students');

        return $this->render('student/announcements.html.twig', [
            'announcements' => $announcements,
        ]);
    }

    #[Route('/student/profile', name: 'app_student_profile', methods: ['GET', 'POST'])]
    public function profile(
        Request $request,
        StudentsRepository $studentsRepository,
        EntityManagerInterface $entityManager,
        UserPasswordHasherInterface $passwordHasher, 
        ActivityLogger $activitylogger
    ): Response {
        // Get the currently authenticated user
        $user = $this->getUser();
        if (!$user) {
            return $this->redirectToRoute('app_login');
        }

        // Find the student profile associated with this user
        $student = $studentsRepository->findOneBy(['user' => $user]);
        if (!$student) {
            // For existing students without user relationships, link the first available student
            $student = $studentsRepository->findOneBy([]);
            if ($student) {
                // Link this student to the user account
                $student->setUser($user);
                $entityManager->flush();
                $this->addFlash('success', 'Your student profile has been linked to your account.');
            } else {
                $this->addFlash('error', 'No student profiles found. Please contact your administrator.');
                return $this->redirectToRoute('app_dashboard');
            }
        }

        // Create profile edit form
        $profileForm = $this->createForm(StudentProfileFormType::class, $student);
        $profileForm->handleRequest($request);

        // Create password change form
        $passwordForm = $this->createForm(ChangePasswordFormType::class);
        $passwordForm->handleRequest($request);

        // Handle profile update
        if ($profileForm->isSubmitted() && $profileForm->isValid()) {
            $entityManager->flush();

            $activitylogger->log(
                'Updated profile',
                'Profile ID: ' . $user->getId()
            );

            $this->addFlash('success', 'Profile updated successfully!');
            return $this->redirectToRoute('app_student_profile'); // Redirect to refresh the page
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
                    return $this->redirectToRoute('app_student_profile');
                }

                // Find the user in database
                $dbUser = $entityManager->getRepository(\App\Entity\User::class)->find($userId);
                if (!$dbUser) {
                    $this->addFlash('error', 'User account not found in database.');
                    return $this->redirectToRoute('app_student_profile');
                }

                // Update password in database user entity
                $dbUser->setPassword($hashedPassword);

                // Update password in Student entity
                $student->setPassword($hashedPassword);

                // Debug: Log password change
                error_log('Password change: Student User ' . $dbUser->getUsername() . ' new hash starts with: ' . substr($hashedPassword, 0, 10));

                // Persist changes
                $entityManager->persist($dbUser);
                $entityManager->persist($student);
                $entityManager->flush();

                $activitylogger->log(
                    'Updated password',
                    'Profile ID: ' . $user->getId()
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
                    return $this->redirectToRoute('app_student_profile');
                }
            }
        }

        return $this->render('student/profile.html.twig', [
            'student' => $student,
            'profileForm' => $profileForm->createView(),
            'changePasswordForm' => $passwordForm->createView(),
        ]);
    }
}
