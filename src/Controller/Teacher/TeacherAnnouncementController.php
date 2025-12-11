<?php

namespace App\Controller\Teacher;

use App\Entity\Announcement;
use App\Form\AnnouncementType;
use App\Repository\AnnouncementRepository;
use App\Repository\TeachersRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

#[Route('/teacher/announcements')]
class TeacherAnnouncementController extends AbstractController
{
    #[Route('', name: 'teacher_announcements')]
    public function index(AnnouncementRepository $announcementRepository, TeachersRepository $teachersRepository): Response
    {
        // For now, get the first teacher - implement proper authentication later
        $teacher = $teachersRepository->findOneBy([]);
        if (!$teacher) {
            throw $this->createNotFoundException('Teacher not found');
        }

        // Get all announcements created by this teacher
        $announcements = $announcementRepository->findByCreator($teacher->getId());

        return $this->render('teacher/announcements/index.html.twig', [
            'announcements' => $announcements,
            'teacher' => $teacher,
        ]);
    }

    #[Route('/new', name: 'teacher_announcements_new', methods: ['GET', 'POST'])]
    public function new(Request $request, EntityManagerInterface $entityManager, TeachersRepository $teachersRepository): Response
    {
        // For now, get the first teacher - implement proper authentication later
        $teacher = $teachersRepository->findOneBy([]);
        if (!$teacher) {
            throw $this->createNotFoundException('Teacher not found');
        }

        $announcement = new Announcement();
        $form = $this->createForm(AnnouncementType::class, $announcement);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $announcement->setCreatedBy($teacher);
            $entityManager->persist($announcement);
            $entityManager->flush();

            $this->addFlash('success', 'Announcement created successfully!');
            return $this->redirectToRoute('teacher_announcements', [], Response::HTTP_SEE_OTHER);
        }

        return $this->render('teacher/announcements/new.html.twig', [
            'announcement' => $announcement,
            'form' => $form,
            'teacher' => $teacher,
        ]);
    }

    #[Route('/{id}', name: 'teacher_announcements_show', methods: ['GET'])]
    public function show(Announcement $announcement, TeachersRepository $teachersRepository): Response
    {
        // For now, get the first teacher - implement proper authentication later
        $teacher = $teachersRepository->findOneBy([]);
        if (!$teacher) {
            throw $this->createNotFoundException('Teacher not found');
        }

        // Check if this announcement was created by the teacher
        if ($announcement->getCreatedBy() !== $teacher) {
            throw $this->createAccessDeniedException('You can only view your own announcements');
        }

        return $this->render('teacher/announcements/show.html.twig', [
            'announcement' => $announcement,
            'teacher' => $teacher,
        ]);
    }

    #[Route('/{id}/edit', name: 'teacher_announcements_edit', methods: ['GET', 'POST'])]
    public function edit(Request $request, Announcement $announcement, EntityManagerInterface $entityManager, TeachersRepository $teachersRepository): Response
    {
        // For now, get the first teacher - implement proper authentication later
        $teacher = $teachersRepository->findOneBy([]);
        if (!$teacher) {
            throw $this->createNotFoundException('Teacher not found');
        }

        // Check if this announcement was created by the teacher
        if ($announcement->getCreatedBy() !== $teacher) {
            throw $this->createAccessDeniedException('You can only edit your own announcements');
        }

        $form = $this->createForm(AnnouncementType::class, $announcement);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $entityManager->flush();

            $this->addFlash('success', 'Announcement updated successfully!');
            return $this->redirectToRoute('teacher_announcements', [], Response::HTTP_SEE_OTHER);
        }

        return $this->render('teacher/announcements/edit.html.twig', [
            'announcement' => $announcement,
            'form' => $form,
            'teacher' => $teacher,
        ]);
    }

    #[Route('/{id}', name: 'teacher_announcements_delete', methods: ['POST'])]
    public function delete(Request $request, Announcement $announcement, EntityManagerInterface $entityManager, TeachersRepository $teachersRepository): Response
    {
        // For now, get the first teacher - implement proper authentication later
        $teacher = $teachersRepository->findOneBy([]);
        if (!$teacher) {
            throw $this->createNotFoundException('Teacher not found');
        }

        // Check if this announcement was created by the teacher
        if ($announcement->getCreatedBy() !== $teacher) {
            throw $this->createAccessDeniedException('You can only delete your own announcements');
        }

        if ($this->isCsrfTokenValid('delete'.$announcement->getId(), $request->getPayload()->getString('_token'))) {
            $entityManager->remove($announcement);
            $entityManager->flush();

            $this->addFlash('success', 'Announcement deleted successfully!');
        }

        return $this->redirectToRoute('teacher_announcements', [], Response::HTTP_SEE_OTHER);
    }

    #[Route('/{id}/toggle', name: 'teacher_announcements_toggle', methods: ['POST'])]
    public function toggle(Request $request, Announcement $announcement, EntityManagerInterface $entityManager, TeachersRepository $teachersRepository): Response
    {
        // For now, get the first teacher - implement proper authentication later
        $teacher = $teachersRepository->findOneBy([]);
        if (!$teacher) {
            throw $this->createNotFoundException('Teacher not found');
        }

        // Check if this announcement was created by the teacher
        if ($announcement->getCreatedBy() !== $teacher) {
            throw $this->createAccessDeniedException('You can only modify your own announcements');
        }

        if ($this->isCsrfTokenValid('toggle'.$announcement->getId(), $request->getPayload()->getString('_token'))) {
            $announcement->setIsActive(!$announcement->isActive());
            $entityManager->flush();

            $this->addFlash('success', 'Announcement ' . ($announcement->isActive() ? 'activated' : 'deactivated') . ' successfully!');
        }

        return $this->redirectToRoute('teacher_announcements', [], Response::HTTP_SEE_OTHER);
    }
}
