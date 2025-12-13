<?php

namespace App\Controller\Admin;

use App\Repository\ActivityLogRepository;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

#[Route('/admin/activity-logs')]
final class ActivityLogsController extends AbstractController
{
    #[Route('/', name: 'admin_activity_logs', methods: ['GET'])]
    public function index(Request $request, ActivityLogRepository $activityLogRepository): Response
    {
        $action = $request->query->get('action');
        $role = $request->query->get('role');
        $dateFrom = $request->query->get('date_from');
        $dateTo = $request->query->get('date_to');

        $logs = $activityLogRepository->findByFilters($action, $role, $dateFrom, $dateTo);

        return $this->render('admin/activity_logs/index.html.twig', [
            'logs' => $logs,
            'filters' => [
                'action' => $action,
                'role' => $role,
                'date_from' => $dateFrom,
                'date_to' => $dateTo,
            ],
        ]);
    }
}