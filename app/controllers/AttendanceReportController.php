<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Core\Controller;
use App\Core\Request;
use App\Services\ServiceFactory;

final class AttendanceReportController extends Controller
{
    public function index(Request $request): void
    {
        if (!$this->hasRole(['ADMIN', 'SUPER'])) {
            $this->view('reports/attendance', [
                'title' => 'Registro de horas',
                'apiHttpCode' => 403,
                'authUser' => ServiceFactory::sessionManager()->getUser(),
                'csrfToken' => get_csrf_token(),
                'flashMessages' => consume_flash(),
            ]);
            return;
        }

        $this->view('reports/attendance', [
            'title' => 'Registro de horas',
            'apiHttpCode' => 200,
            'authUser' => ServiceFactory::sessionManager()->getUser(),
            'csrfToken' => get_csrf_token(),
            'flashMessages' => consume_flash(),
        ]);
    }

    public function employers(Request $request): void
    {
        if (!$this->hasRole(['ADMIN', 'SUPER'])) {
            $this->json(['code' => '403', 'message' => 'No tiene permisos', 'data' => null], 403);
            return;
        }

        $response = ServiceFactory::attendanceService()->getAllEmployers();
        $httpCode = (int) ($response['http_code'] ?? 200);

        if ($httpCode === 401 || $httpCode === 406) {
            ServiceFactory::authService()->logout();
            $this->json(['code' => (string) $httpCode, 'message' => 'Sesion expirada', 'data' => null, 'sessionClosed' => true], $httpCode);
            return;
        }

        $this->json($response, $httpCode >= 100 ? $httpCode : 200);
    }

    public function search(Request $request): void
    {
        if (!$this->hasRole(['ADMIN', 'SUPER'])) {
            $this->json(['code' => '403', 'message' => 'No tiene permisos', 'data' => null], 403);
            return;
        }

        if (!validate_csrf_token((string) $request->input('_csrf_token', ''))) {
            $this->json(['code' => '403', 'message' => 'Token CSRF invalido', 'data' => null], 403);
            return;
        }

        $pin = sanitize_text((string) $request->input('pin', ''));
        $startDate = sanitize_text((string) $request->input('start_date', ''));
        $endDate = sanitize_text((string) $request->input('end_date', ''));

        if ($pin === '' || $startDate === '' || $endDate === '') {
            $this->json(['code' => '422', 'message' => 'Seleccione el colaborador y ambas fechas.', 'data' => null], 422);
            return;
        }

        if (!preg_match('/^\d{4}-\d{2}-\d{2}$/', $startDate)
            || !preg_match('/^\d{4}-\d{2}-\d{2}$/', $endDate)
            || $startDate > $endDate) {
            $this->json(['code' => '422', 'message' => 'El rango de fechas no es valido.', 'data' => null], 422);
            return;
        }

        [$startYear, $startMonth, $startDay] = array_map('intval', explode('-', $startDate));
        [$endYear, $endMonth, $endDay] = array_map('intval', explode('-', $endDate));
        if (!checkdate($startMonth, $startDay, $startYear) || !checkdate($endMonth, $endDay, $endYear)) {
            $this->json(['code' => '422', 'message' => 'El rango de fechas no es valido.', 'data' => null], 422);
            return;
        }

        $response = ServiceFactory::attendanceService()->getAttendance(
            $pin,
            $startDate . 'T00:00:00',
            $endDate . 'T23:59:59'
        );
        $httpCode = (int) ($response['http_code'] ?? 200);

        if ($httpCode === 401 || $httpCode === 406) {
            ServiceFactory::authService()->logout();
            $this->json(['code' => (string) $httpCode, 'message' => 'Sesion expirada', 'data' => null, 'sessionClosed' => true], $httpCode);
            return;
        }

        $this->json($response, $httpCode >= 100 ? $httpCode : 200);
    }

    private function hasRole(array $allowedRoles): bool
    {
        $user = ServiceFactory::sessionManager()->getUser();
        $roleName = strtoupper(trim((string) ($user['rolename'] ?? '')));
        return in_array($roleName, $allowedRoles, true);
    }
}
