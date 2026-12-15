<?php

declare(strict_types=1);

use App\Controllers\AuthController;
use App\Controllers\ArticleController;
use App\Controllers\DashboardController;
use App\Controllers\PermissionController;
use App\Controllers\SignatureDependencyController;
use App\Controllers\TraceController;
use App\Controllers\UserController;
use App\Controllers\VacationRequestController;
use App\Controllers\AttendanceReportController;
use App\Middleware\AuthMiddleware;

return [
    ['method' => 'GET', 'path' => '/', 'handler' => [AuthController::class, 'showLogin']],
    ['method' => 'GET', 'path' => '/login', 'handler' => [AuthController::class, 'showLogin']],
    ['method' => 'POST', 'path' => '/login', 'handler' => [AuthController::class, 'login']],
    ['method' => 'POST', 'path' => '/logout', 'handler' => [AuthController::class, 'logout'], 'middleware' => [AuthMiddleware::class]],

    ['method' => 'GET', 'path' => '/dashboard', 'handler' => [DashboardController::class, 'index'], 'middleware' => [AuthMiddleware::class]],

    ['method' => 'GET', 'path' => '/users', 'handler' => [UserController::class, 'index'], 'middleware' => [AuthMiddleware::class]],
    ['method' => 'GET', 'path' => '/users/change-password', 'handler' => [UserController::class, 'changePassword'], 'middleware' => [AuthMiddleware::class]],
    ['method' => 'GET', 'path' => '/users/list', 'handler' => [UserController::class, 'list'], 'middleware' => [AuthMiddleware::class]],
    ['method' => 'POST', 'path' => '/users/update-password', 'handler' => [UserController::class, 'updatePassword'], 'middleware' => [AuthMiddleware::class]],
    ['method' => 'POST', 'path' => '/users/store', 'handler' => [UserController::class, 'store'], 'middleware' => [AuthMiddleware::class]],
    ['method' => 'POST', 'path' => '/users/update', 'handler' => [UserController::class, 'update'], 'middleware' => [AuthMiddleware::class]],

    ['method' => 'GET', 'path' => '/articles', 'handler' => [ArticleController::class, 'index'], 'middleware' => [AuthMiddleware::class]],
    ['method' => 'POST', 'path' => '/articles/list', 'handler' => [ArticleController::class, 'list'], 'middleware' => [AuthMiddleware::class]],
    ['method' => 'POST', 'path' => '/articles/detail', 'handler' => [ArticleController::class, 'detail'], 'middleware' => [AuthMiddleware::class]],

    ['method' => 'GET', 'path' => '/rrhh/solicitud-vacaciones', 'handler' => [VacationRequestController::class, 'my'], 'middleware' => [AuthMiddleware::class]],
    ['method' => 'GET', 'path' => '/rrhh/solicitud-vacaciones/crear', 'handler' => [VacationRequestController::class, 'create'], 'middleware' => [AuthMiddleware::class]],
    ['method' => 'GET', 'path' => '/rrhh/solicitud-licencia/crear', 'handler' => [VacationRequestController::class, 'createLicense'], 'middleware' => [AuthMiddleware::class]],
    ['method' => 'POST', 'path' => '/rrhh/solicitud-licencia/store', 'handler' => [VacationRequestController::class, 'storeLicense'], 'middleware' => [AuthMiddleware::class]],
    ['method' => 'GET', 'path' => '/rrhh/solicitud-incapacidad/crear', 'handler' => [VacationRequestController::class, 'createMedicalLeave'], 'middleware' => [AuthMiddleware::class]],
    ['method' => 'POST', 'path' => '/rrhh/solicitud-incapacidad/store', 'handler' => [VacationRequestController::class, 'storeMedicalLeave'], 'middleware' => [AuthMiddleware::class]],
    ['method' => 'GET', 'path' => '/rrhh/solicitud-vacaciones/detalle', 'handler' => [VacationRequestController::class, 'detail'], 'middleware' => [AuthMiddleware::class]],
    ['method' => 'POST', 'path' => '/rrhh/solicitud-vacaciones/store', 'handler' => [VacationRequestController::class, 'store'], 'middleware' => [AuthMiddleware::class]],
    ['method' => 'POST', 'path' => '/rrhh/solicitud-vacaciones/save-signature', 'handler' => [VacationRequestController::class, 'saveSignature'], 'middleware' => [AuthMiddleware::class]],
    ['method' => 'POST', 'path' => '/rrhh/solicitud-vacaciones/reject', 'handler' => [VacationRequestController::class, 'reject'], 'middleware' => [AuthMiddleware::class]],
    ['method' => 'POST', 'path' => '/rrhh/solicitud-vacaciones/adjust', 'handler' => [VacationRequestController::class, 'adjust'], 'middleware' => [AuthMiddleware::class]],
    ['method' => 'POST', 'path' => '/rrhh/solicitud-vacaciones/upload-comprobante', 'handler' => [VacationRequestController::class, 'uploadFileVacationRequest'], 'middleware' => [AuthMiddleware::class]],

    ['method' => 'GET', 'path' => '/rrhh/solicitudes-vacaciones', 'handler' => [VacationRequestController::class, 'all'], 'middleware' => [AuthMiddleware::class]],
    ['method' => 'POST', 'path' => '/rrhh/solicitudes-vacaciones/list', 'handler' => [VacationRequestController::class, 'listAll'], 'middleware' => [AuthMiddleware::class]],
    ['method' => 'POST', 'path' => '/rrhh/solicitudes-vacaciones/signers', 'handler' => [VacationRequestController::class, 'signers'], 'middleware' => [AuthMiddleware::class]],
    ['method' => 'GET', 'path' => '/rrhh/solicitudes-vacaciones/all-signers', 'handler' => [VacationRequestController::class, 'allSigners'], 'middleware' => [AuthMiddleware::class]],
    ['method' => 'POST', 'path' => '/rrhh/solicitudes-vacaciones/edit-signer', 'handler' => [VacationRequestController::class, 'editSigner'], 'middleware' => [AuthMiddleware::class]],
    ['method' => 'POST', 'path' => '/rrhh/solicitudes-vacaciones/files', 'handler' => [VacationRequestController::class, 'files'], 'middleware' => [AuthMiddleware::class]],
    ['method' => 'POST', 'path' => '/rrhh/solicitudes-vacaciones/add-signers', 'handler' => [VacationRequestController::class, 'addSigners'], 'middleware' => [AuthMiddleware::class]],
    ['method' => 'POST', 'path' => '/rrhh/solicitudes-vacaciones/upload-file-to-sign', 'handler' => [VacationRequestController::class, 'uploadFileToSign'], 'middleware' => [AuthMiddleware::class]],
    ['method' => 'POST', 'path' => '/rrhh/solicitudes-vacaciones/extend-medical-leave', 'handler' => [VacationRequestController::class, 'extendMedicalLeave'], 'middleware' => [AuthMiddleware::class]],
    ['method' => 'GET', 'path' => '/rrhh/calendario-vacaciones', 'handler' => [VacationRequestController::class, 'calendar'], 'middleware' => [AuthMiddleware::class]],

    ['method' => 'GET', 'path' => '/rrhh/solicitudes-para-firmar', 'handler' => [VacationRequestController::class, 'toSign'], 'middleware' => [AuthMiddleware::class]],
    ['method' => 'GET', 'path' => '/rrhh/vacaciones/descargar', 'handler' => [VacationRequestController::class, 'downloadFile'], 'middleware' => [AuthMiddleware::class]],

    ['method' => 'GET', 'path' => '/rrhh/dependencia-firma', 'handler' => [SignatureDependencyController::class, 'index'], 'middleware' => [AuthMiddleware::class]],
    ['method' => 'POST', 'path' => '/rrhh/dependencia-firma/list', 'handler' => [SignatureDependencyController::class, 'list'], 'middleware' => [AuthMiddleware::class]],
    ['method' => 'POST', 'path' => '/rrhh/dependencia-firma/users', 'handler' => [SignatureDependencyController::class, 'users'], 'middleware' => [AuthMiddleware::class]],
    ['method' => 'POST', 'path' => '/rrhh/dependencia-firma/store', 'handler' => [SignatureDependencyController::class, 'store'], 'middleware' => [AuthMiddleware::class]],
    ['method' => 'POST', 'path' => '/rrhh/dependencia-firma/update', 'handler' => [SignatureDependencyController::class, 'update'], 'middleware' => [AuthMiddleware::class]],

    ['method' => 'GET', 'path' => '/reportes/vacaciones', 'handler' => [VacationRequestController::class, 'vacationReport'], 'middleware' => [AuthMiddleware::class]],
    ['method' => 'POST', 'path' => '/reportes/vacaciones/list', 'handler' => [VacationRequestController::class, 'vacationReportList'], 'middleware' => [AuthMiddleware::class]],
    ['method' => 'GET', 'path' => '/reportes/registro-horas', 'handler' => [AttendanceReportController::class, 'index'], 'middleware' => [AuthMiddleware::class]],
    ['method' => 'GET', 'path' => '/reportes/registro-horas/employers', 'handler' => [AttendanceReportController::class, 'employers'], 'middleware' => [AuthMiddleware::class]],
    ['method' => 'POST', 'path' => '/reportes/registro-horas/search', 'handler' => [AttendanceReportController::class, 'search'], 'middleware' => [AuthMiddleware::class]],

    ['method' => 'GET',  'path' => '/admin/traces',      'handler' => [TraceController::class, 'index'], 'middleware' => [AuthMiddleware::class]],
    ['method' => 'POST', 'path' => '/admin/traces/list', 'handler' => [TraceController::class, 'list'],  'middleware' => [AuthMiddleware::class]],

    ['method' => 'GET',  'path' => '/permisos/agregar',                'handler' => [PermissionController::class, 'addForm'], 'middleware' => [AuthMiddleware::class]],
    ['method' => 'POST', 'path' => '/permisos/permisos-por-pantalla',  'handler' => [PermissionController::class, 'permissionsByScreen'], 'middleware' => [AuthMiddleware::class]],
    ['method' => 'POST', 'path' => '/permisos/guardar',                'handler' => [PermissionController::class, 'store'], 'middleware' => [AuthMiddleware::class]],
    ['method' => 'POST', 'path' => '/permisos/eliminar-permiso',       'handler' => [PermissionController::class, 'deletePermission'], 'middleware' => [AuthMiddleware::class]],
    ['method' => 'GET',  'path' => '/permisos',                        'handler' => [PermissionController::class, 'index'], 'middleware' => [AuthMiddleware::class]],
];
