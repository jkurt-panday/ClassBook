<?php
// src/Controller/DashboardController.php

namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;

class DashboardController extends AbstractController
{
    #[Route('/dashboard', name: 'app_dashboard')]
    public function index(): Response
    {
        // Normally fetch from database, but here’s mock data:
        $classes = [
            ['name' => 'Math 101', 'teacher' => 'Mr. Smith', 'students' => 30],
            ['name' => 'English Literature', 'teacher' => 'Ms. Johnson', 'students' => 25],
            ['name' => 'Physics', 'teacher' => 'Dr. Brown', 'students' => 20],
            ['name' => 'History', 'teacher' => 'Mrs. Davis', 'students' => 28],
            ['name' => 'Science', 'teacher' => 'Mrs. Stacey', 'students' => 34]
        ];

        // uses the 'dashboard' folder from 'template' folder
        return $this->render('dashboard/index.html.twig', [
            'controller_name' => 'DashboardController'
        ]);
    }
}

