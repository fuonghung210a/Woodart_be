<?php

namespace App\Http\Controllers\Api;

use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Foundation\Bus\DispatchesJobs;
use Illuminate\Foundation\Validation\ValidatesRequests;
use Illuminate\Http\JsonResponse;
use Illuminate\Routing\Controller as BaseController;
use Illuminate\Support\Facades\Log;
use Symfony\Component\HttpFoundation\Response;

class Controller extends BaseController
{
    use AuthorizesRequests, DispatchesJobs, ValidatesRequests;

    protected function respond(
        int $status,
            $data = [],
        string $message = '',
        array $meta = [],
        $total = []
    ): JsonResponse {
        return response()->json([
            'success' => $status >= 200 && $status < 300,
            'status'  => $status,
            'message' => $message,
            'data'    => $data,
            'meta'    => $meta,
            'total'   => $total,
        ], $status);
    }

    public function response200($data = [], $meta = [], $mess = 'Thao tác thành công!', $total = []): JsonResponse
    {
        return $this->respond(Response::HTTP_OK, $data, $mess, $meta, $total);
    }

    public function response204(): JsonResponse
    {
        return $this->respond(Response::HTTP_NO_CONTENT);
    }

    public function response400($msg = null): JsonResponse
    {
        return $this->respond(Response::HTTP_BAD_REQUEST, [], $msg ?? trans('response.error_400'));
    }

    public function response401($msg = null): JsonResponse
    {
        return $this->respond(Response::HTTP_UNAUTHORIZED, [], $msg ?? trans('response.error_401'));
    }

    public function response403($msg = null): JsonResponse
    {
        return $this->respond(Response::HTTP_FORBIDDEN, [], $msg ?? trans('response.error_403'));
    }

    public function response404($msg = null): JsonResponse
    {
        return $this->respond(Response::HTTP_NOT_FOUND, [], $msg ?? trans('response.error_404'));
    }

    public function response422($msg = null): JsonResponse
    {
        return $this->respond(Response::HTTP_UNPROCESSABLE_ENTITY, [], $msg ?? 'Validation failed');
    }

    public function response500($msg = null): JsonResponse
    {
        Log::error($msg);
        return $this->respond(Response::HTTP_INTERNAL_SERVER_ERROR, [], 'Có lỗi, vui lòng thử lại.');
    }

    public function response503($msg = null): JsonResponse
    {
        return $this->respond(Response::HTTP_SERVICE_UNAVAILABLE, [], $msg ?? trans('response.error_503'));
    }
}
