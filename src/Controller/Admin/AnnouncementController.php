<?php

namespace App\Controller\Admin;

use App\Entity\Announcement;
use App\Form\AnnouncementType;
use App\Repository\AnnouncementRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use App\Service\ActivityLogger;

#[Route('/admin/announcements')]
final class AnnouncementController extends AbstractController
{
    #[Route(name: 'app_announcements_index', methods: ['GET'])]
    public function index(AnnouncementRepository $announcementRepository): Response
    {
        // Get all announcements from all teachers and admins
        $allAnnouncements = $announcementRepository->findAll();

        // Sort by creation date (newest first)
        usort($allAnnouncements, function($a, $b) {
            return $b->getCreatedAt() <=> $a->getCreatedAt();
        });

        return $this->render('admin/announcements/index.html.twig', [
            'announcements' => $allAnnouncements,
        ]);
    }

    #[Route('/new', name: 'app_announcements_new', methods: ['GET', 'POST'])]
    public function new(Request $request, EntityManagerInterface $entityManager, ActivityLogger $activityLogger): Response
    {
        $announcement = new Announcement();
        $form = $this->createForm(AnnouncementType::class, $announcement);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            // Set the creator automatically (assuming admin is logged in as teacher)
            // For now, we'll get the first teacher - you should implement proper user authentication
            $teacher = $entityManager->getRepository(\App\Entity\Teachers::class)->findOneBy([]);
            if ($teacher) {
                $announcement->setCreatedBy($teacher);
            }

            $entityManager->persist($announcement);
            $entityManager->flush();

            $activityLogger->log(
                'Created announcement',
                'Announcement ID: ' . $announcement->getId()
            );

            return $this->redirectToRoute('app_announcements_index', [], Response::HTTP_SEE_OTHER);
        }

        return $this->render('admin/announcements/new.html.twig', [
            'announcement' => $announcement,
            'form' => $form,
        ]);
    }

    #[Route('/{id}', name: 'app_announcements_show', methods: ['GET'])]
    public function show(Announcement $announcement): Response
    {
        return $this->render('admin/announcements/show.html.twig', [
            'announcement' => $announcement,
        ]);
    }

    #[Route('/{id}/edit', name: 'app_announcements_edit', methods: ['GET', 'POST'])]
    public function edit(Request $request, Announcement $announcement, EntityManagerInterface $entityManager, ActivityLogger $activityLogger): Response
    {
        $form = $this->createForm(AnnouncementType::class, $announcement);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $entityManager->flush();

            $activityLogger->log(
                'Edit announcement',
                'Announcement ID: ' . $announcement->getId()
            );

            return $this->redirectToRoute('app_announcements_index', [], Response::HTTP_SEE_OTHER);
        }

        return $this->render('admin/announcements/edit.html.twig', [
            'announcement' => $announcement,
            'form' => $form,
        ]);
    }

    #[Route('/{id}', name: 'app_announcements_delete', methods: ['POST'])]
    public function delete(Request $request, Announcement $announcement, EntityManagerInterface $entityManager, ActivityLogger $activityLogger): Response
    {
        if ($this->isCsrfTokenValid('delete'.$announcement->getId(), $request->getPayload()->getString('_token'))) {
            $entityManager->remove($announcement);
            $entityManager->flush();

            $activityLogger->log(
                'Deleted announcement',
                'Announcement ID: ' . $announcement->getId()
            );
        }

        return $this->redirectToRoute('app_announcements_index', [], Response::HTTP_SEE_OTHER);
    }

    #[Route('/{id}/toggle', name: 'app_announcements_toggle', methods: ['POST'])]
    public function toggle(Request $request, Announcement $announcement, EntityManagerInterface $entityManager, ActivityLogger $activityLogger): Response
    {
        if ($this->isCsrfTokenValid('toggle'.$announcement->getId(), $request->getPayload()->getString('_token'))) {
            $announcement->setIsActive(!$announcement->isActive());
            $entityManager->flush();

            $activityLogger->log(
                'Toggled announcement',
                'Announcement ID: ' . $announcement->getId()
            );
        }

        return $this->redirectToRoute('app_announcements_index', [], Response::HTTP_SEE_OTHER);
    }
}
