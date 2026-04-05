<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Services\Admin\DashboardService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

/**
 * Dashboard Controller
 * 
 * Handles all dashboard data operations including:
 * - Overview statistics and metrics
 * - Chart data for visualizations
 * - Recent activities
 * - Upcoming events
 * - Global search functionality
 * 
 * @package App\Http\Controllers
 */
class DashboardController extends Controller
{
    /**
     * @var DashboardService
     */
    protected $service;

    /**
     * DashboardController constructor.
     * 
     * @param DashboardService $service
     */
    public function __construct(DashboardService $service)
    {
        $this->service = $service;
    }

    /**
     * Get dashboard overview data
     * 
     * @param Request $request
     * @return JsonResponse
     */
    public function index(Request $request): JsonResponse
    {
        $data = $this->service->getOverviewData($request->user());
        
        return response()->json([
            'status' => 'success',
            'data' => $data
        ]);
    }

    /**
     * Get chart data for dashboard visualizations
     * 
     * @param Request $request
     * @return JsonResponse
     */
    public function chartData(Request $request): JsonResponse
    {
        $period = $request->query('period', 'monthly');
        $data = $this->service->getChartData($request->user(), $period);

        return response()->json([
            'status' => 'success',
            'data' => $data
        ]);
    }

    /**
     * Get recent activities
     * 
     * @param Request $request
     * @return JsonResponse
     */
    public function recentActivities(Request $request): JsonResponse
    {
        $limit = $request->query('limit', 5);
        $activities = $this->service->getRecentActivities($request->user(), $limit);

        return response()->json([
            'status' => 'success',
            'data' => $activities
        ]);
    }

    /**
     * Get upcoming events
     * 
     * @param Request $request
     * @return JsonResponse
     */
    public function upcomingEvents(Request $request): JsonResponse
    {
        $events = $this->service->getUpcomingEvents($request->user());

        return response()->json([
            'status' => 'success',
            'data' => $events
        ]);
    }

    /**
     * Perform global search across all modules
     * 
     * @param Request $request
     * @return JsonResponse
     */
    public function globalSearch(Request $request): JsonResponse
    {
        $query = $request->input('query');
        $filter = $request->input('filter', 'all');
        
        $results = $this->service->globalSearch($query, $filter);

        return response()->json([
            'status' => 'success',
            'data' => $results
        ]);
    }
}