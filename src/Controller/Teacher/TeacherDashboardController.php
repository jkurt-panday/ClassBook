<?php

namespace App\Controller\Teacher;

use App\Repository\AnnouncementRepository;
use App\Repository\ClassesRepository;
use App\Repository\StudentsRepository;
use App\Repository\TeachersRepository;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

// #[Route('/teacher')]
class TeacherDashboardController extends AbstractController
{
    #[Route('/teacher', name: 'teacher_dashboard')]
    public function dashboard(
        ClassesRepository $classesRepository,
        StudentsRepository $studentsRepository,
        AnnouncementRepository $announcementRepository,
        TeachersRepository $teachersRepository
    ): Response {
        // For now, we'll get the first teacher - you should implement proper authentication
        $teacher = $teachersRepository->findOneBy([]);
        if (!$teacher) {
            throw $this->createNotFoundException('No teacher found');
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

    #[Route('/profile', name: 'teacher_profile')]
    public function profile(TeachersRepository $teachersRepository): Response
    {
        // For now, get the first teacher - implement proper authentication later
        $teacher = $teachersRepository->findOneBy([]);
        if (!$teacher) {
            throw $this->createNotFoundException('Teacher not found');
        }

        return $this->render('teacher/profile.html.twig', [
            'teacher' => $teacher,
        ]);
    }
}
