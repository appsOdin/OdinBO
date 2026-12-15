<?php

declare(strict_types=1);

namespace App\Services;

/**
 * Creates service graph instances.
 */
final class ServiceFactory
{
    public static function sessionManager(): SessionManager
    {
        return new SessionManager();
    }

    public static function apiService(): ApiService
    {
        $session = self::sessionManager();
        $apiService = new ApiService($session);
        $tokenManager = new TokenManager($session, $apiService);
        $apiService->setTokenManager($tokenManager);

        return $apiService;
    }

    public static function authService(): AuthService
    {
        return new AuthService(self::apiService(), self::sessionManager());
    }

    public static function userService(): UserService
    {
        return new UserService(self::apiService());
    }

    public static function articleService(): ArticleService
    {
        return new ArticleService(self::apiService());
    }

    public static function vacationRequestService(): VacationRequestService
    {
        return new VacationRequestService(self::apiService());
    }

    public static function traceService(): TraceService
    {
        return new TraceService(self::apiService());
    }

    public static function permissionService(): PermissionService
    {
        return new PermissionService(self::apiService());
    }

    public static function signatureDependencyService(): SignatureDependencyService
    {
        return new SignatureDependencyService(self::apiService());
    }

    public static function attendanceService(): AttendanceService
    {
        return new AttendanceService(self::apiService());
    }
}
