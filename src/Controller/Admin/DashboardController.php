<?php

// src/Controller/Admin/DashboardController.php
namespace App\Controller\Admin;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

// still needs the 'Class' Repository
use App\Repository\TeachersRepository;
use App\Repository\StudentsRepository;
// use App\Repository\ParentsRepository;
use App\Repository\ClassesRepository;

class DashboardController extends AbstractController
{
    // routing or destination
    #[Route('/admin', name: 'admin_dashboard')]
    public function index(

        // Inject the repositories, from 'Repository' folder
        TeachersRepository $teachersRepository,
        StudentsRepository $studentsRepository,
        // ParentsRepository $parentsRepository,
        ClassesRepository $classesRepository
    ): Response
    {

        // Fetch the counts, built in function
        $teacherCount = $teachersRepository->count([]);
        $studentCount = $studentsRepository->count([]);
        // $parentCount = $parentsRepository->count([]);
        $classesCount = $classesRepository->count([]);

        return $this->render('admin/dashboard/index.html.twig', [
            // key,                 value
            'controller_name' => 'DashboardController',
            // Pass the counts to the template
            'teacher_count' => $teacherCount,
            'student_count' => $studentCount,
            // 'parent_count' => $parentCount,
            'classes_count' => $classesCount
        ]);
    }
}
