<?php

namespace App\Controller;

use App\Repository\AnnouncementRepository;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;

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
}
