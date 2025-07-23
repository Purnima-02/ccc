<?php

namespace App\Http\Middleware;

use Closure;
use Domain\ActivityLog\Jobs\LogUserActivity;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use JsonException;

class ActivityLogger
{
    protected array $allowedActions = [
        'store',
        'update',
        'delete',
        'destroy',
        'bulk',
        'status',
        'download',
        'info',
        'remove',
        'change-password',
    ];

    /**
     * @throws JsonException
     */
    public function handle(Request $request, Closure $next)
    {
        if (Auth::check()) {
            $actionType = $this->getActionType($request);

            if ($this->shouldLogAction($actionType)) {
                $modelData = $this->getModelData($request);

                $ipAddress = $request->ip();
                $metadata = $this->getLocationFromIP($ipAddress);
                $userAgent = $request->header('User-Agent');

                $logData = [
                    'user_id' => Auth::id(),
                    'action_type' => $actionType,
                    'description' => $this->getActionDescription($request),
                    'ip_address' => $ipAddress,
                    'modified_by' => Auth::id(),
                    'added_by' => Auth::id(),
                    'url' => $request->url(),
                    'model_class' => $modelData['model_class'] ?? null,
                    'model_id' => $modelData['model_id'] ?? null,
                    'metadata' => json_encode($metadata, JSON_THROW_ON_ERROR),
                    'user_agent' => $userAgent,
                ];

                Log::info('LogUserActivity Data:', $logData);
                LogUserActivity::dispatch($logData);
            }
        }

        return $next($request);
    }

    private function getLocationFromIP($ip): array
    {
        $response = Http::get("http://ip-api.com/json/{$ip}");

        if ($response->successful()) {
            return $response->json();
        }

        $alternativeAPI = Http::get("https://ipinfo.io/{$ip}/json");

        if ($alternativeAPI->successful()) {
            return $alternativeAPI->json();
        }

        return [];
    }

    private function shouldLogAction(string $actionType): bool
    {
        foreach ($this->allowedActions as $action) {
            if (str_contains($actionType, $action)) {
                return true;
            }
        }
        return false;
    }

    private function getActionType($request): string
    {
        return $request->route()->getName();
    }

    private function getActionDescription($request): string
    {
        return 'User performed ' . $request->method() . ' on ' . $request->url();
    }

    private function getModelData($request): array
    {
        $modelData = [
            'model_class' => null,
            'model_id' => null,
        ];

        foreach ($request->route()->parameters() as $parameter) {
            if (is_object($parameter) && method_exists($parameter, 'getTable')) {
                $modelData['model_class'] = get_class($parameter);
                $modelData['model_id'] = $parameter->getKey();
                break;
            }
        }

        return $modelData;
    }
}
