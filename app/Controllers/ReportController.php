<?php

namespace App\Controllers;

use App\Models\ReservationModel;
use App\Models\RoomModel;
use App\Models\BuildingModel;

class ReportController extends BaseController
{
    private function getFilteredData($request)
    {
        $reservationModel = new ReservationModel();

        $startDate = $request->getGet('start_date');
        $endDate = $request->getGet('end_date');
        $buildingId = $request->getGet('building_id');
        $roomId = $request->getGet('room_id');

        $conditions = [];

        if (!empty($buildingId)) {
            $conditions['rooms.building_id'] = $buildingId;
        }

        if (!empty($roomId)) {
            $conditions['reservations.room_id'] = $roomId;
        }

        if (!empty($startDate)) {
            $conditions['reservations.date >='] = $startDate;
        }

        if (!empty($endDate)) {
            $conditions['reservations.date <='] = $endDate;
        }

        return $reservationModel->getDetailedReservations($conditions);
    }

    public function index()
    {
        $roomModel = new RoomModel();
        $buildingModel = new BuildingModel();

        $data['reservations'] = $this->getFilteredData($this->request);
        $data['rooms'] = $roomModel->where('status', 'active')->orderBy('name', 'ASC')->findAll();
        $data['buildings'] = $buildingModel->orderBy('name', 'ASC')->findAll();

        // Keep filter inputs to show in view
        $data['filters'] = [
            'start_date'  => $this->request->getGet('start_date') ?: '',
            'end_date'    => $this->request->getGet('end_date') ?: '',
            'building_id' => $this->request->getGet('building_id') ?: '',
            'room_id'     => $this->request->getGet('room_id') ?: ''
        ];

        return view('reports/index', $data);
    }

    public function exportPdf()
    {
        $data['reservations'] = $this->getFilteredData($this->request);
        $data['filters'] = [
            'start_date' => $this->request->getGet('start_date') ?: '',
            'end_date'   => $this->request->getGet('end_date') ?: ''
        ];
        return view('reports/print', $data);
    }

    public function exportExcel()
    {
        $reservations = $this->getFilteredData($this->request);

        $filename = 'Laporan_Reservasi_SIRA_' . date('Ymd_His') . '.csv';

        // Headers for CSV download
        header('Content-Type: text/csv; charset=utf-8');
        header('Content-Disposition: attachment; filename=' . $filename);

        $output = fopen('php://output', 'w');

        // Add UTF-8 BOM for proper Excel encoding
        fprintf($output, chr(0xEF).chr(0xBB).chr(0xBF));

        // Column headers
        fputcsv($output, [
            'No', 
            'Pemohon', 
            'NIM/NIDN', 
            'Ruangan', 
            'Gedung', 
            'Tanggal', 
            'Waktu Mulai', 
            'Waktu Selesai', 
            'Keperluan', 
            'Peserta', 
            'Status'
        ], ';'); // Use semicolon as separator for Excel friendliness

        $no = 1;
        foreach ($reservations as $res) {
            fputcsv($output, [
                $no++,
                $res['user_name'],
                $res['user_id_number'],
                $res['room_name'],
                $res['building_name'],
                $res['date'],
                $res['time_start'],
                $res['time_end'],
                $res['purpose'],
                $res['participants'],
                strtoupper($res['status'])
            ], ';');
        }

        fclose($output);
        exit;
    }
}
