<?php

declare(strict_types=1);

namespace App\Services;

final class AttendanceService
{
    public function __construct(private readonly ApiService $apiService)
    {
    }

    public function getAllEmployers(): array
    {
        return $this->apiService->get('/api/Attendance/GetAllEmployer');
    }

    public function getAttendance(string $pin, string $startDate, string $endDate): array
    {
        return $this->apiService->post('/api/Attendance/GetAttendance', [
            'pin' => $pin,
            'star_date' => $startDate,
            'end_date' => $endDate,
        ]);
    }
}
