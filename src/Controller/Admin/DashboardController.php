<?php

// src/Controller/Admin/DashboardController.php
namespace App\Controller\Admin;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

// still needs the 'Class' Repository
use App\Repository\TeachersRepository;
use App\Repository\StudentsRepository;
use App\Repository\ParentsRepository;

class DashboardController extends AbstractController
{
    #[Route('/admin', name: 'admin_dashboard')]
    public function index(

        // Inject the repositories
        TeachersRepository $teachersRepository,
        StudentsRepository $studentsRepository,
        ParentsRepository $parentsRepository,
    ): Response
    {

        // Fetch the counts
        $teacherCount = $teachersRepository->count([]);
        $studentCount = $studentsRepository->count([]);
        $parentCount = $parentsRepository->count([]);

        return $this->render('admin/dashboard/index.html.twig', [
            'controller_name' => 'DashboardController',
            // Pass the counts to the template
            'teacher_count' => $teacherCount,
            'student_count' => $studentCount,
            'parent_count' => $parentCount,
        ]);
    }
}
