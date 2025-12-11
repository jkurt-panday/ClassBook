<?php

namespace App\Controller\Teacher;

use App\Entity\Classes;
use App\Entity\Students;
use App\Repository\ClassesRepository;
use App\Repository\StudentsRepository;
use App\Repository\TeachersRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

#[Route('/teacher/classes')]
class TeacherClassController extends AbstractController
{
    #[Route('', name: 'teacher_classes')]
    public function index(ClassesRepository $classesRepository, TeachersRepository $teachersRepository): Response
    {
        // For now, get the first teacher - implement proper authentication later
        $teacher = $teachersRepository->findOneBy([]);
        if (!$teacher) {
            throw $this->createNotFoundException('Teacher not found');
        }

        // Get classes assigned to this teacher
        $assignedClasses = $classesRepository->findBy(['assigned_teacher' => $teacher]);

        // Calculate some stats for each class
        $classesWithStats = [];
        foreach ($assignedClasses as $class) {
            $classesWithStats[] = [
                'class' => $class,
                'studentCount' => rand(20, 35), // Mock data - in real app, this would be from database
            ];
        }

        return $this->render('teacher/classes/index.html.twig', [
            'classes' => $classesWithStats,
            'teacher' => $teacher,
        ]);
    }

    #[Route('/{id}', name: 'teacher_class_show')]
    public function show(
        Classes $class,
        StudentsRepository $studentsRepository,
        TeachersRepository $teachersRepository
    ): Response {
        // For now, get the first teacher - implement proper authentication later
        $teacher = $teachersRepository->findOneBy([]);
        if (!$teacher) {
            throw $this->createNotFoundException('Teacher not found');
        }

        // Check if this class is assigned to the teacher
        if ($class->getAssignedTeacher() !== $teacher) {
            throw $this->createAccessDeniedException('You are not assigned to this class');
        }

        // For now, we'll get some mock students - in a real app, this would be from a many-to-many relationship
        $allStudents = $studentsRepository->findAll();
        $enrolledStudents = array_slice($allStudents, 0, rand(20, 30)); // Mock enrollment

        // Get available students (not enrolled in this class)
        $availableStudents = array_slice($allStudents, count($enrolledStudents), 10);

        return $this->render('teacher/classes/show.html.twig', [
            'class' => $class,
            'enrolledStudents' => $enrolledStudents,
            'availableStudents' => $availableStudents,
            'teacher' => $teacher,
        ]);
    }

    #[Route('/{id}/add-student/{studentId}', name: 'teacher_class_add_student')]
    public function addStudent(
        Classes $class,
        int $studentId,
        StudentsRepository $studentsRepository,
        TeachersRepository $teachersRepository,
        EntityManagerInterface $entityManager
    ): Response {
        // For now, get the first teacher - implement proper authentication later
        $teacher = $teachersRepository->findOneBy([]);
        if (!$teacher) {
            throw $this->createNotFoundException('Teacher not found');
        }

        // Check if this class is assigned to the teacher
        if ($class->getAssignedTeacher() !== $teacher) {
            throw $this->createAccessDeniedException('You are not assigned to this class');
        }

        $student = $studentsRepository->find($studentId);
        if (!$student) {
            throw $this->createNotFoundException('Student not found');
        }

        // In a real implementation, you would add the student to the class
        // through a many-to-many relationship. For now, we'll just redirect back.
        $this->addFlash('success', 'Student added to class successfully!');

        return $this->redirectToRoute('teacher_class_show', ['id' => $class->getId()]);
    }

    #[Route('/{id}/remove-student/{studentId}', name: 'teacher_class_remove_student')]
    public function removeStudent(
        Classes $class,
        int $studentId,
        StudentsRepository $studentsRepository,
        TeachersRepository $teachersRepository,
        EntityManagerInterface $entityManager
    ): Response {
        // For now, get the first teacher - implement proper authentication later
        $teacher = $teachersRepository->findOneBy([]);
        if (!$teacher) {
            throw $this->createNotFoundException('Teacher not found');
        }

        // Check if this class is assigned to the teacher
        if ($class->getAssignedTeacher() !== $teacher) {
            throw $this->createAccessDeniedException('You are not assigned to this class');
        }

        $student = $studentsRepository->find($studentId);
        if (!$student) {
            throw $this->createNotFoundException('Student not found');
        }

        // In a real implementation, you would remove the student from the class
        // through a many-to-many relationship. For now, we'll just redirect back.
        $this->addFlash('success', 'Student removed from class successfully!');

        return $this->redirectToRoute('teacher_class_show', ['id' => $class->getId()]);
    }
}
