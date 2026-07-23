<?php

namespace Modules\Advertisements\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Modules\Advertisements\DTO\ApproveAdvertisementDTO;
use Modules\Advertisements\DTO\ArchiveAdvertisementDTO;
use Modules\Advertisements\DTO\CorrectionRequestDTO;
use Modules\Advertisements\DTO\MarkAsSoldDTO;
use Modules\Advertisements\DTO\PauseAdvertisementDTO;
use Modules\Advertisements\DTO\PublishAdvertisementDTO;
use Modules\Advertisements\DTO\RejectAdvertisementDTO;
use Modules\Advertisements\DTO\RestoreAdvertisementDTO;
use Modules\Advertisements\DTO\ResumeAdvertisementDTO;
use Modules\Advertisements\DTO\SubmitAdvertisementDTO;
use Modules\Advertisements\Http\Requests\ApproveAdvertisementRequest;
use Modules\Advertisements\Http\Requests\ArchiveAdvertisementRequest;
use Modules\Advertisements\Http\Requests\CorrectionRequestRequest;
use Modules\Advertisements\Http\Requests\PublishAdvertisementRequest;
use Modules\Advertisements\Http\Requests\RejectAdvertisementRequest;
use Modules\Advertisements\Http\Requests\SubmitAdvertisementRequest;
use Modules\Advertisements\Http\Resources\AdvertisementResource;
use Modules\Advertisements\Models\Advertisement;
use Modules\Advertisements\Services\AdvertisementWorkflowService;

/**
 * Advertisement Workflow Controller
 *
 * REST API endpoints for advertisement workflow actions.
 */
class AdvertisementWorkflowController extends Controller
{
    public function __construct(
        protected AdvertisementWorkflowService $workflowService
    ) {}

    /**
     * Submit advertisement for review
     * POST /advertisements/{uuid}/submit
     */
    public function submit(
        string $uuid,
        SubmitAdvertisementRequest $request
    ): JsonResponse {
        $advertisement = Advertisement::where('uuid', $uuid)->firstOrFail();

        $dto = SubmitAdvertisementDTO::fromArray($request->validated());
        $response = $this->workflowService->submit($advertisement, $dto);

        if (!$response->success) {
            return response()->json([
                'success' => false,
                'message' => $response->message,
            ], 422);
        }

        return response()->json([
            'success' => true,
            'message' => $response->message,
            'data' => [
                'advertisement' => new AdvertisementResource($advertisement),
                'old_state' => $response->old_state,
                'new_state' => $response->new_state,
            ],
        ], 200);
    }

    /**
     * Approve advertisement
     * POST /advertisements/{uuid}/approve
     */
    public function approve(
        string $uuid,
        ApproveAdvertisementRequest $request
    ): JsonResponse {
        $advertisement = Advertisement::where('uuid', $uuid)->firstOrFail();

        $dto = ApproveAdvertisementDTO::fromArray($request->validated());
        $response = $this->workflowService->approve($advertisement, $dto);

        if (!$response->success) {
            return response()->json([
                'success' => false,
                'message' => $response->message,
            ], 422);
        }

        return response()->json([
            'success' => true,
            'message' => $response->message,
            'data' => [
                'advertisement' => new AdvertisementResource($advertisement),
                'old_state' => $response->old_state,
                'new_state' => $response->new_state,
            ],
        ], 200);
    }

    /**
     * Reject advertisement
     * POST /advertisements/{uuid}/reject
     */
    public function reject(
        string $uuid,
        RejectAdvertisementRequest $request
    ): JsonResponse {
        $advertisement = Advertisement::where('uuid', $uuid)->firstOrFail();

        $dto = RejectAdvertisementDTO::fromArray($request->validated());
        $response = $this->workflowService->reject($advertisement, $dto);

        if (!$response->success) {
            return response()->json([
                'success' => false,
                'message' => $response->message,
            ], 422);
        }

        return response()->json([
            'success' => true,
            'message' => $response->message,
            'data' => [
                'advertisement' => new AdvertisementResource($advertisement),
                'old_state' => $response->old_state,
                'new_state' => $response->new_state,
            ],
        ], 200);
    }

    /**
     * Request correction
     * POST /advertisements/{uuid}/correction
     */
    public function correction(
        string $uuid,
        CorrectionRequestRequest $request
    ): JsonResponse {
        $advertisement = Advertisement::where('uuid', $uuid)->firstOrFail();

        $dto = CorrectionRequestDTO::fromArray($request->validated());
        $response = $this->workflowService->requestCorrection($advertisement, $dto);

        if (!$response->success) {
            return response()->json([
                'success' => false,
                'message' => $response->message,
            ], 422);
        }

        return response()->json([
            'success' => true,
            'message' => $response->message,
            'data' => [
                'advertisement' => new AdvertisementResource($advertisement),
                'old_state' => $response->old_state,
                'new_state' => $response->new_state,
            ],
        ], 200);
    }

    /**
     * Publish advertisement
     * POST /advertisements/{uuid}/publish
     */
    public function publish(
        string $uuid,
        PublishAdvertisementRequest $request
    ): JsonResponse {
        $advertisement = Advertisement::where('uuid', $uuid)->firstOrFail();

        $dto = PublishAdvertisementDTO::fromArray($request->validated());
        $response = $this->workflowService->publish($advertisement, $dto);

        if (!$response->success) {
            return response()->json([
                'success' => false,
                'message' => $response->message,
            ], 422);
        }

        return response()->json([
            'success' => true,
            'message' => $response->message,
            'data' => [
                'advertisement' => new AdvertisementResource($advertisement),
                'old_state' => $response->old_state,
                'new_state' => $response->new_state,
            ],
        ], 200);
    }

    /**
     * Pause advertisement
     * POST /advertisements/{uuid}/pause
     */
    public function pause(
        string $uuid,
        Request $request
    ): JsonResponse {
        $advertisement = Advertisement::where('uuid', $uuid)->firstOrFail();

        $dto = PauseAdvertisementDTO::fromArray($request->validated());
        $response = $this->workflowService->pause($advertisement, $dto);

        if (!$response->success) {
            return response()->json([
                'success' => false,
                'message' => $response->message,
            ], 422);
        }

        return response()->json([
            'success' => true,
            'message' => $response->message,
            'data' => [
                'advertisement' => new AdvertisementResource($advertisement),
                'old_state' => $response->old_state,
                'new_state' => $response->new_state,
            ],
        ], 200);
    }

    /**
     * Resume advertisement
     * POST /advertisements/{uuid}/resume
     */
    public function resume(
        string $uuid,
        Request $request
    ): JsonResponse {
        $advertisement = Advertisement::where('uuid', $uuid)->firstOrFail();

        $dto = ResumeAdvertisementDTO::fromArray($request->validated());
        $response = $this->workflowService->resume($advertisement, $dto);

        if (!$response->success) {
            return response()->json([
                'success' => false,
                'message' => $response->message,
            ], 422);
        }

        return response()->json([
            'success' => true,
            'message' => $response->message,
            'data' => [
                'advertisement' => new AdvertisementResource($advertisement),
                'old_state' => $response->old_state,
                'new_state' => $response->new_state,
            ],
        ], 200);
    }

    /**
     * Archive advertisement
     * POST /advertisements/{uuid}/archive
     */
    public function archive(
        string $uuid,
        ArchiveAdvertisementRequest $request
    ): JsonResponse {
        $advertisement = Advertisement::where('uuid', $uuid)->firstOrFail();

        $dto = ArchiveAdvertisementDTO::fromArray($request->validated());
        $response = $this->workflowService->archive($advertisement, $dto);

        if (!$response->success) {
            return response()->json([
                'success' => false,
                'message' => $response->message,
            ], 422);
        }

        return response()->json([
            'success' => true,
            'message' => $response->message,
            'data' => [
                'advertisement' => new AdvertisementResource($advertisement),
                'old_state' => $response->old_state,
                'new_state' => $response->new_state,
            ],
        ], 200);
    }

    /**
     * Restore advertisement
     * POST /advertisements/{uuid}/restore
     */
    public function restore(
        string $uuid,
        Request $request
    ): JsonResponse {
        $advertisement = Advertisement::where('uuid', $uuid)->firstOrFail();

        $dto = RestoreAdvertisementDTO::fromArray($request->validated());
        $response = $this->workflowService->restore($advertisement, $dto);

        if (!$response->success) {
            return response()->json([
                'success' => false,
                'message' => $response->message,
            ], 422);
        }

        return response()->json([
            'success' => true,
            'message' => $response->message,
            'data' => [
                'advertisement' => new AdvertisementResource($advertisement),
                'old_state' => $response->old_state,
                'new_state' => $response->new_state,
            ],
        ], 200);
    }

    /**
     * Mark advertisement as sold
     * POST /advertisements/{uuid}/sold
     */
    public function sold(
        string $uuid,
        Request $request
    ): JsonResponse {
        $advertisement = Advertisement::where('uuid', $uuid)->firstOrFail();

        $dto = MarkAsSoldDTO::fromArray($request->validated());
        $response = $this->workflowService->markAsSold($advertisement, $dto);

        if (!$response->success) {
            return response()->json([
                'success' => false,
                'message' => $response->message,
            ], 422);
        }

        return response()->json([
            'success' => true,
            'message' => $response->message,
            'data' => [
                'advertisement' => new AdvertisementResource($advertisement),
                'old_state' => $response->old_state,
                'new_state' => $response->new_state,
            ],
        ], 200);
    }

    /**
     * Get workflow state info
     * GET /advertisements/{uuid}/workflow-state
     */
    public function getWorkflowState(string $uuid): JsonResponse
    {
        $advertisement = Advertisement::where('uuid', $uuid)->firstOrFail();

        return response()->json([
            'success' => true,
            'data' => [
                'uuid' => $advertisement->uuid,
                'current_state' => $advertisement->status->value,
                'state_label' => $advertisement->status->value,
                'created_at' => $advertisement->created_at,
                'updated_at' => $advertisement->updated_at,
            ],
        ], 200);
    }
}
