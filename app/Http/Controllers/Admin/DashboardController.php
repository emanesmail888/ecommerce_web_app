<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Services\ChatService;
use App\Services\DashboardService;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function __invoke(DashboardService $dashboard, ChatService $chat): View
    {
        return view('admin.index', [
            'stats' => $dashboard->stats(),
            'latestOrders' => $dashboard->latestOrders(),
            'lowStock' => $dashboard->lowStockProducts(),
            'unreadChats' => $chat->unreadForAdmins(),
        ]);
    }
}
