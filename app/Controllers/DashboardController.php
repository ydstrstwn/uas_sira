<?php

namespace App\Controllers;

use App\Models\RoomModel;
use App\Models\ReservationModel;
use App\Models\UserModel;
use App\Models\LogModel;

class DashboardController extends BaseController
{
    public function index()
    {
        $roomModel = new RoomModel();
        $reservationModel = new ReservationModel();
        $userModel = new UserModel();
        $logModel = new LogModel();

        $today = date('Y-m-d');

        // Counts
        $data['total_rooms'] = $roomModel->countAllResults();
        $data['total_reservations'] = $reservationModel->countAllResults();
        $data['reservations_today'] = $reservationModel->where('date', $today)->countAllResults();
        $data['reservations_pending'] = $reservationModel->where('status', 'pending')->countAllResults();
        $data['reservations_approved'] = $reservationModel->where('status', 'approved')->countAllResults();
        $data['rooms_in_use'] = $reservationModel->where('status', 'checkedin')->countAllResults();

        // Recent Logs (for admin and staff)
        $data['recent_logs'] = $logModel->getDetailedLogs(8);

        // Recent Reservations (limit 5)
        $data['recent_reservations'] = $reservationModel->getDetailedReservations();
        $data['recent_reservations'] = array_slice($data['recent_reservations'], 0, 5);

        // Monthly Reservation Statistics for Chart.js
        $db = \Config\Database::connect();
        $currentYear = date('Y');
        $monthlyStats = $db->table('reservations')
                           ->select('MONTH(date) as month, COUNT(*) as count')
                           ->where('YEAR(date)', $currentYear)
                           ->groupBy('MONTH(date)')
                           ->get()
                           ->getResultArray();

        // Initialize 12 months array with 0
        $chartData = array_fill(1, 12, 0);
        foreach ($monthlyStats as $stat) {
            $chartData[(int)$stat['month']] = (int)$stat['count'];
        }
        $data['monthly_chart_data'] = array_values($chartData);

        return view('dashboard/index', $data);
    }
}
