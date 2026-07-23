<?php

namespace Modules\Advertisements\Services;

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Modules\Advertisements\Adapters\AdvertisementWorkflowAdapter;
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
use App\Models\User;
use Modules\Advertisements\DTO\WorkflowActionResponseDTO;
use Modules\Advertisements\Enums\AdvertisementStatus;
use Modules\Advertisements\Models\Advertisement;

/**
 * Advertisement Workflow Service
 *
 * High-level workflow orchestration service.
 * Coordinates workflow operations, validation, and audit logging.
 */
class AdvertisementWorkflowService
{
    protected AdvertisementWorkflowAdapter $workflowAdapter;

    public function __construct(AdvertisementWorkflowAdapter $workflowAdapter)
    {
        $this->workflowAdapter = $workflowAdapter;
    }

    /**
     * Submit advertisement for review
     */
    public function submit(
        Advertisement $advertisement,
        SubmitAdvertisementDTO $dto
    ): WorkflowActionResponseDTO {
        return DB::transaction(function () use ($advertisement, $dto) {
            try {
                $oldState = $advertisement->status->value;
                $adapterResponse = $this->workflowAdapter->submit($advertisement, $dto->toArray());
                if (!$adapterResponse->success) {
                    Log::error('Submit advertisement failed: ' . $adapterResponse->message, [
                        'advertisement_id' => $advertisement->id,
                        'uuid' => $advertisement->uuid,
                    ]);
                    return $this->failResponse($adapterResponse->message ?: 'Failed to submit advertisement');
                }

                $advertisement->refresh();

                Log::info('Advertisement submitted', [
                    'advertisement_id' => $advertisement->id,
                    'old_state' => $oldState,
                    'new_state' => $advertisement->status->value,
                ]);

                return $this->successResponse(
                    'Advertisement submitted successfully',
                    $oldState,
                    $advertisement->status->value,
                    $advertisement
                );
            } catch (\Exception $e) {
                Log::error('Submit advertisement failed: ' . $e->getMessage());
                return $this->failResponse($e->getMessage());
            }
        });
    }

    /**
     * Approve advertisement
     */
    public function approve(
        Advertisement $advertisement,
        ApproveAdvertisementDTO $dto
    ): WorkflowActionResponseDTO {
        return DB::transaction(function () use ($advertisement, $dto) {
            try {
                $oldState = $advertisement->status->value;
                if (!$this->workflowAdapter->approve($advertisement, $dto->toArray())->success) {
                    return $this->failResponse('Failed to approve advertisement');
                }

                $advertisement->refresh();

                Log::info('Advertisement approved', [
                    'advertisement_id' => $advertisement->id,
                    'reason' => $dto->reason ?? null,
                ]);

                return $this->successResponse(
                    'Advertisement approved successfully',
                    $oldState,
                    $advertisement->status->value,
                    $advertisement
                );
            } catch (\Exception $e) {
                Log::error('Approve advertisement failed: ' . $e->getMessage());
                return $this->failResponse($e->getMessage());
            }
        });
    }

    /**
     * Reject advertisement
     */
    public function reject(
        Advertisement $advertisement,
        RejectAdvertisementDTO $dto
    ): WorkflowActionResponseDTO {
        return DB::transaction(function () use ($advertisement, $dto) {
            try {
                $oldState = $advertisement->status->value;
                if (!$this->workflowAdapter->reject($advertisement, $dto->toArray())->success) {
                    return $this->failResponse('Failed to reject advertisement');
                }

                $advertisement->refresh();

                Log::info('Advertisement rejected', [
                    'advertisement_id' => $advertisement->id,
                    'reason' => $dto->reason,
                ]);

                return $this->successResponse(
                    'Advertisement rejected successfully',
                    $oldState,
                    $advertisement->status->value,
                    $advertisement
                );
            } catch (\Exception $e) {
                Log::error('Reject advertisement failed: ' . $e->getMessage());
                return $this->failResponse($e->getMessage());
            }
        });
    }

    /**
     * Request correction
     */
    public function requestCorrection(
        Advertisement $advertisement,
        CorrectionRequestDTO $dto
    ): WorkflowActionResponseDTO {
        return DB::transaction(function () use ($advertisement, $dto) {
            try {
                $oldState = $advertisement->status->value;
                if (!$this->workflowAdapter->requestCorrection($advertisement, $dto->toArray())->success) {
                    return $this->failResponse('Failed to request correction');
                }

                $advertisement->refresh();

                Log::info('Correction requested', [
                    'advertisement_id' => $advertisement->id,
                    'reason' => $dto->reason,
                ]);

                return $this->successResponse(
                    'Correction requested successfully',
                    $oldState,
                    $advertisement->status->value,
                    $advertisement
                );
            } catch (\Exception $e) {
                Log::error('Request correction failed: ' . $e->getMessage());
                return $this->failResponse($e->getMessage());
            }
        });
    }

    /**
     * Publish advertisement
     */
    public function publish(
        Advertisement $advertisement,
        PublishAdvertisementDTO $dto
    ): WorkflowActionResponseDTO {
        return DB::transaction(function () use ($advertisement, $dto) {
            try {
                $oldState = $advertisement->status->value;
                if (!$this->workflowAdapter->publish($advertisement, $dto->toArray())->success) {
                    return $this->failResponse('Failed to publish advertisement');
                }

                $advertisement->refresh();

                Log::info('Advertisement published', [
                    'advertisement_id' => $advertisement->id,
                ]);

                return $this->successResponse(
                    'Advertisement published successfully',
                    $oldState,
                    $advertisement->status->value,
                    $advertisement
                );
            } catch (\Exception $e) {
                Log::error('Publish advertisement failed: ' . $e->getMessage());
                return $this->failResponse($e->getMessage());
            }
        });
    }

    /**
     * Pause advertisement
     */
    public function pause(
        Advertisement $advertisement,
        PauseAdvertisementDTO $dto
    ): WorkflowActionResponseDTO {
        return DB::transaction(function () use ($advertisement, $dto) {
            try {
                $oldState = $advertisement->status->value;
                if (!$this->workflowAdapter->pause($advertisement, $dto->toArray())->success) {
                    return $this->failResponse('Failed to pause advertisement');
                }

                $advertisement->refresh();

                Log::info('Advertisement paused', [
                    'advertisement_id' => $advertisement->id,
                ]);

                return $this->successResponse(
                    'Advertisement paused successfully',
                    $oldState,
                    $advertisement->status->value,
                    $advertisement
                );
            } catch (\Exception $e) {
                Log::error('Pause advertisement failed: ' . $e->getMessage());
                return $this->failResponse($e->getMessage());
            }
        });
    }

    /**
     * Resume advertisement
     */
    public function resume(
        Advertisement $advertisement,
        ResumeAdvertisementDTO $dto
    ): WorkflowActionResponseDTO {
        return DB::transaction(function () use ($advertisement, $dto) {
            try {
                $oldState = $advertisement->status->value;
                if (!$this->workflowAdapter->resume($advertisement, $dto->toArray())->success) {
                    return $this->failResponse('Failed to resume advertisement');
                }

                $advertisement->refresh();

                Log::info('Advertisement resumed', [
                    'advertisement_id' => $advertisement->id,
                ]);

                return $this->successResponse(
                    'Advertisement resumed successfully',
                    $oldState,
                    $advertisement->status->value,
                    $advertisement
                );
            } catch (\Exception $e) {
                Log::error('Resume advertisement failed: ' . $e->getMessage());
                return $this->failResponse($e->getMessage());
            }
        });
    }

    /**
     * Archive advertisement
     */
    public function archive(
        Advertisement $advertisement,
        ArchiveAdvertisementDTO $dto
    ): WorkflowActionResponseDTO {
        return DB::transaction(function () use ($advertisement, $dto) {
            try {
                $oldState = $advertisement->status->value;
                if (!$this->workflowAdapter->archive($advertisement, $dto->toArray())->success) {
                    return $this->failResponse('Failed to archive advertisement');
                }

                $advertisement->refresh();

                Log::info('Advertisement archived', [
                    'advertisement_id' => $advertisement->id,
                ]);

                return $this->successResponse(
                    'Advertisement archived successfully',
                    $oldState,
                    $advertisement->status->value,
                    $advertisement
                );
            } catch (\Exception $e) {
                Log::error('Archive advertisement failed: ' . $e->getMessage());
                return $this->failResponse($e->getMessage());
            }
        });
    }

    /**
     * Restore advertisement
     */
    public function restore(
        Advertisement $advertisement,
        RestoreAdvertisementDTO $dto
    ): WorkflowActionResponseDTO {
        return DB::transaction(function () use ($advertisement, $dto) {
            try {
                $oldState = $advertisement->status->value;
                $restoreToState = AdvertisementStatus::tryFrom($dto->restore_to_state ?? 'Draft') ?? AdvertisementStatus::Draft;

                if (!$this->workflowAdapter->restore($advertisement, array_merge($dto->toArray(), ['restore_to_state' => $restoreToState]))->success) {
                    return $this->failResponse('Failed to restore advertisement');
                }

                $advertisement->refresh();

                Log::info('Advertisement restored', [
                    'advertisement_id' => $advertisement->id,
                    'restored_to' => $restoreToState->value,
                ]);

                return $this->successResponse(
                    'Advertisement restored successfully',
                    $oldState,
                    $advertisement->status->value,
                    $advertisement
                );
            } catch (\Exception $e) {
                Log::error('Restore advertisement failed: ' . $e->getMessage());
                return $this->failResponse($e->getMessage());
            }
        });
    }

    /**
     * Mark advertisement as sold
     */
    public function markAsSold(
        Advertisement $advertisement,
        MarkAsSoldDTO $dto
    ): WorkflowActionResponseDTO {
        return DB::transaction(function () use ($advertisement, $dto) {
            try {
                $oldState = $advertisement->status->value;
                if (!$this->workflowAdapter->markAsSold($advertisement, $dto->toArray())->success) {
                    return $this->failResponse('Failed to mark advertisement as sold');
                }

                $advertisement->refresh();

                Log::info('Advertisement marked as sold', [
                    'advertisement_id' => $advertisement->id,
                ]);

                return $this->successResponse(
                    'Advertisement marked as sold successfully',
                    $oldState,
                    $advertisement->status->value,
                    $advertisement
                );
            } catch (\Exception $e) {
                Log::error('Mark as sold failed: ' . $e->getMessage());
                return $this->failResponse($e->getMessage());
            }
        });
    }

    /**
     * Check authorization
     */

    /**
     * Create success response
     */
    protected function successResponse(
        string $message,
        string $oldState,
        string $newState,
        Advertisement $advertisement
    ): WorkflowActionResponseDTO {
        $response = new WorkflowActionResponseDTO();
        $response->success = true;
        $response->message = $message;
        $response->old_state = $oldState;
        $response->new_state = $newState;
        $response->advertisement = $this->formatAdvertisementData($advertisement);

        return $response;
    }

    /**
     * Create failure response
     */
    protected function failResponse(string $message): WorkflowActionResponseDTO
    {
        $response = new WorkflowActionResponseDTO();
        $response->success = false;
        $response->message = $message;

        return $response;
    }

    /**
     * Format advertisement data for response
     */
    protected function formatAdvertisementData(Advertisement $advertisement): array
    {
        return [
            'id' => $advertisement->id,
            'uuid' => $advertisement->uuid,
            'title' => $advertisement->title,
            'status' => $advertisement->status->value,
            'created_at' => $advertisement->created_at,
            'updated_at' => $advertisement->updated_at,
        ];
    }

    protected function authorize(string $action, Advertisement $advertisement, ?User $user): bool
    {
        // For now, workflows are authorized by route/controller guards.
        // If additional permission checks are needed, implement them here.
        return true;
    }

    public function applyTransition(?User $user, Advertisement $advertisement, string $action, array $payload = []): bool
    {
        $this->authorize($action, $advertisement, $user);

        $action = strtolower($action);
        return match ($action) {
            'submit' => $this->workflowAdapter->submit($advertisement, $payload)->success,
            'approve' => $this->workflowAdapter->approve($advertisement, $payload)->success,
            'reject' => $this->workflowAdapter->reject($advertisement, $payload)->success,
            'correction' => $this->workflowAdapter->requestCorrection($advertisement, $payload)->success,
            'publish' => $this->workflowAdapter->publish($advertisement, $payload)->success,
            'pause' => $this->workflowAdapter->pause($advertisement, $payload)->success,
            'resume' => $this->workflowAdapter->resume($advertisement, $payload)->success,
            'archive' => $this->workflowAdapter->archive($advertisement, $payload)->success,
            'restore' => $this->workflowAdapter->restore($advertisement, $payload)->success,
            'expire' => $this->workflowAdapter->expire($advertisement, $payload)->success,
            'sold' => $this->workflowAdapter->markAsSold($advertisement, $payload)->success,
            default => false,
        };
    }
}
