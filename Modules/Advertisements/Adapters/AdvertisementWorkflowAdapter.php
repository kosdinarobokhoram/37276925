<?php

namespace Modules\Advertisements\Adapters;

use App\Models\WorkflowDefinition;
use App\Models\WorkflowInstance;
use App\Services\Workflow\WorkflowEngine;
use Database\Seeders\AdvertisementWorkflowDefinitionSeeder;
use Modules\Advertisements\Models\Advertisement;
use Modules\Advertisements\DTO\WorkflowActionResponseDTO;
use Illuminate\Support\Facades\DB;

/**
 * AdvertisementWorkflowAdapter
 * 
 * Backward compatibility adapter that translates Advertisement-specific
 * workflow calls to the generic Workflow Engine.
 * 
 * This allows existing Advertisement workflow code to continue working
 * while internally using the new generic workflow system.
 * 
 * Example:
 *   Old API: $service->submit($advertisement, $dto)
 *   New API: Internally calls $workflowEngine->transition(...)
 */
class AdvertisementWorkflowAdapter
{
    protected WorkflowEngine $workflowEngine;
    protected ?WorkflowDefinition $definition = null;

    public function __construct(WorkflowEngine $workflowEngine)
    {
        $this->workflowEngine = $workflowEngine;
    }

    /**
     * Get or create the Advertisement workflow definition
     */
    protected function getWorkflowDefinition(): WorkflowDefinition
    {
        if ($this->definition) {
            return $this->definition;
        }

        $this->definition = $this->workflowEngine->getDefinition('advertisement.approval');

        if (!$this->definition) {
            app(AdvertisementWorkflowDefinitionSeeder::class)->run();
            $this->definition = $this->workflowEngine->getDefinition('advertisement.approval');
        }

        if (!$this->definition) {
            throw new \Exception(
                'Advertisement workflow definition could not be created.'
            );
        }

        return $this->definition;
    }

    /**
     * Ensure a workflow instance exists for an advertisement.
     */
    public function ensureWorkflowInstance(Advertisement $advertisement): WorkflowInstance
    {
        return $this->getOrCreateInstance($advertisement);
    }

    /**
     * Get or create workflow instance for an advertisement
     */
    protected function getOrCreateInstance(Advertisement $advertisement): WorkflowInstance
    {
        $definition = $this->getWorkflowDefinition();

        // Check if instance already exists
        $instance = $this->workflowEngine->getInstance('Advertisement', $advertisement->id, $definition->id);

        if ($instance) {
            return $instance;
        }

        // Create a new workflow instance
        return $this->workflowEngine->start(
            $definition,
            'Advertisement',
            $advertisement->id,
            ['migrated_from_old_system' => false]
        );
    }

    /**
     * Submit advertisement for review
     * 
     * Maps to: Draft → PendingReview transition
     */
    public function submit(
        Advertisement $advertisement,
        array $payload = []
    ): WorkflowActionResponseDTO {
        return DB::transaction(function () use ($advertisement, $payload) {
            try {
                $instance = $this->getOrCreateInstance($advertisement);
                $definition = $this->getWorkflowDefinition();

                // Get the transition
                $transition = $definition->transitions()
                    ->where('key', 'submit')
                    ->firstOrFail();

                $oldState = $instance->currentState->key;

                // Execute transition
                $step = $this->workflowEngine->transition($instance, $transition, $payload);

                // Refresh instance and sync advertisement status
                $instance->refresh();
                $this->syncAdvertisementStatus($advertisement, $instance);

                return $this->successResponse(
                    'Advertisement submitted successfully',
                    $oldState,
                    $instance->currentState->key,
                    $advertisement
                );
            } catch (\Exception $e) {
                return $this->failResponse($e->getMessage());
            }
        });
    }

    /**
     * Approve advertisement
     * 
     * Maps to: PendingReview → Approved transition
     */
    public function approve(
        Advertisement $advertisement,
        array $payload = []
    ): WorkflowActionResponseDTO {
        return DB::transaction(function () use ($advertisement, $payload) {
            try {
                $instance = $this->getOrCreateInstance($advertisement);
                $definition = $this->getWorkflowDefinition();

                $transition = $definition->transitions()
                    ->where('key', 'approve')
                    ->firstOrFail();

                $oldState = $instance->currentState->key;

                $step = $this->workflowEngine->transition($instance, $transition, $payload);

                $instance->refresh();
                $this->syncAdvertisementStatus($advertisement, $instance);

                return $this->successResponse(
                    'Advertisement approved successfully',
                    $oldState,
                    $instance->currentState->key,
                    $advertisement
                );
            } catch (\Exception $e) {
                return $this->failResponse($e->getMessage());
            }
        });
    }

    /**
     * Reject advertisement
     * 
     * Maps to: PendingReview → Rejected transition
     */
    public function reject(
        Advertisement $advertisement,
        array $payload = []
    ): WorkflowActionResponseDTO {
        return DB::transaction(function () use ($advertisement, $payload) {
            try {
                $instance = $this->getOrCreateInstance($advertisement);
                $definition = $this->getWorkflowDefinition();

                $transition = $definition->transitions()
                    ->where('key', 'reject')
                    ->firstOrFail();

                $oldState = $instance->currentState->key;

                $step = $this->workflowEngine->transition($instance, $transition, $payload);

                $instance->refresh();
                $this->syncAdvertisementStatus($advertisement, $instance);

                return $this->successResponse(
                    'Advertisement rejected successfully',
                    $oldState,
                    $instance->currentState->key,
                    $advertisement
                );
            } catch (\Exception $e) {
                return $this->failResponse($e->getMessage());
            }
        });
    }

    /**
     * Request correction
     * 
     * Maps to: PendingReview → NeedsCorrection transition
     */
    public function requestCorrection(
        Advertisement $advertisement,
        array $payload = []
    ): WorkflowActionResponseDTO {
        return DB::transaction(function () use ($advertisement, $payload) {
            try {
                $instance = $this->getOrCreateInstance($advertisement);
                $definition = $this->getWorkflowDefinition();

                $transition = $definition->transitions()
                    ->where('key', 'request_correction')
                    ->firstOrFail();

                $oldState = $instance->currentState->key;

                $step = $this->workflowEngine->transition($instance, $transition, $payload);

                $instance->refresh();
                $this->syncAdvertisementStatus($advertisement, $instance);

                return $this->successResponse(
                    'Correction requested successfully',
                    $oldState,
                    $instance->currentState->key,
                    $advertisement
                );
            } catch (\Exception $e) {
                return $this->failResponse($e->getMessage());
            }
        });
    }

    /**
     * Publish advertisement
     * 
     * Maps to: Approved → Published transition
     */
    public function publish(
        Advertisement $advertisement,
        array $payload = []
    ): WorkflowActionResponseDTO {
        return DB::transaction(function () use ($advertisement, $payload) {
            try {
                $instance = $this->getOrCreateInstance($advertisement);
                $definition = $this->getWorkflowDefinition();

                $transition = $definition->transitions()
                    ->where('key', 'publish')
                    ->firstOrFail();

                $oldState = $instance->currentState->key;

                // Set published_at timestamp
                $advertisement->published_at = now();
                $advertisement->save();

                $step = $this->workflowEngine->transition($instance, $transition, $payload);

                $instance->refresh();
                $this->syncAdvertisementStatus($advertisement, $instance);

                return $this->successResponse(
                    'Advertisement published successfully',
                    $oldState,
                    $instance->currentState->key,
                    $advertisement
                );
            } catch (\Exception $e) {
                return $this->failResponse($e->getMessage());
            }
        });
    }

    /**
     * Pause advertisement
     * 
     * Maps to: Published → Paused transition
     */
    public function pause(
        Advertisement $advertisement,
        array $payload = []
    ): WorkflowActionResponseDTO {
        return DB::transaction(function () use ($advertisement, $payload) {
            try {
                $instance = $this->getOrCreateInstance($advertisement);
                $definition = $this->getWorkflowDefinition();

                $transition = $definition->transitions()
                    ->where('key', 'pause')
                    ->firstOrFail();

                $oldState = $instance->currentState->key;

                $step = $this->workflowEngine->transition($instance, $transition, $payload);

                $instance->refresh();
                $this->syncAdvertisementStatus($advertisement, $instance);

                return $this->successResponse(
                    'Advertisement paused successfully',
                    $oldState,
                    $instance->currentState->key,
                    $advertisement
                );
            } catch (\Exception $e) {
                return $this->failResponse($e->getMessage());
            }
        });
    }

    /**
     * Resume advertisement
     * 
     * Maps to: Paused → Published transition
     */
    public function resume(
        Advertisement $advertisement,
        array $payload = []
    ): WorkflowActionResponseDTO {
        return DB::transaction(function () use ($advertisement, $payload) {
            try {
                $instance = $this->getOrCreateInstance($advertisement);
                $definition = $this->getWorkflowDefinition();

                $transition = $definition->transitions()
                    ->where('key', 'resume')
                    ->firstOrFail();

                $oldState = $instance->currentState->key;

                $step = $this->workflowEngine->transition($instance, $transition, $payload);

                $instance->refresh();
                $this->syncAdvertisementStatus($advertisement, $instance);

                return $this->successResponse(
                    'Advertisement resumed successfully',
                    $oldState,
                    $instance->currentState->key,
                    $advertisement
                );
            } catch (\Exception $e) {
                return $this->failResponse($e->getMessage());
            }
        });
    }

    /**
     * Archive advertisement
     * 
     * Maps to: Various → Archived transition
     */
    public function archive(
        Advertisement $advertisement,
        array $payload = []
    ): WorkflowActionResponseDTO {
        return DB::transaction(function () use ($advertisement, $payload) {
            try {
                $instance = $this->getOrCreateInstance($advertisement);
                $definition = $this->getWorkflowDefinition();

                // Get the appropriate archive transition based on current state
                $transition = $definition->transitions()
                    ->where('to_state_id', $definition->states()
                        ->where('key', 'archived')
                        ->first()
                        ->id)
                    ->where('from_state_id', $instance->currentState->id)
                    ->first();

                if (!$transition) {
                    throw new \Exception("Cannot archive from current state");
                }

                $oldState = $instance->currentState->key;

                $step = $this->workflowEngine->transition($instance, $transition, $payload);

                $instance->refresh();
                $this->syncAdvertisementStatus($advertisement, $instance);

                return $this->successResponse(
                    'Advertisement archived successfully',
                    $oldState,
                    $instance->currentState->key,
                    $advertisement
                );
            } catch (\Exception $e) {
                return $this->failResponse($e->getMessage());
            }
        });
    }

    /**
     * Restore advertisement
     * 
     * Maps to: Archived → Draft transition
     */
    public function restore(
        Advertisement $advertisement,
        array $payload = []
    ): WorkflowActionResponseDTO {
        return DB::transaction(function () use ($advertisement, $payload) {
            try {
                $instance = $this->getOrCreateInstance($advertisement);
                $definition = $this->getWorkflowDefinition();

                $transition = $definition->transitions()
                    ->where('key', 'restore')
                    ->firstOrFail();

                $oldState = $instance->currentState->key;

                $step = $this->workflowEngine->transition($instance, $transition, $payload);

                $instance->refresh();
                $this->syncAdvertisementStatus($advertisement, $instance);

                return $this->successResponse(
                    'Advertisement restored successfully',
                    $oldState,
                    $instance->currentState->key,
                    $advertisement
                );
            } catch (\Exception $e) {
                return $this->failResponse($e->getMessage());
            }
        });
    }

    /**
     * Expire advertisement
     * 
     * Maps to: Published → Expired transition
     */
    public function expire(
        Advertisement $advertisement,
        array $payload = []
    ): WorkflowActionResponseDTO {
        return DB::transaction(function () use ($advertisement, $payload) {
            try {
                $instance = $this->getOrCreateInstance($advertisement);
                $definition = $this->getWorkflowDefinition();

                $transition = $definition->transitions()
                    ->where('key', 'expire')
                    ->firstOrFail();

                $oldState = $instance->currentState->key;

                $step = $this->workflowEngine->transition($instance, $transition, $payload);

                $instance->refresh();
                $this->syncAdvertisementStatus($advertisement, $instance);

                return $this->successResponse(
                    'Advertisement expired successfully',
                    $oldState,
                    $instance->currentState->key,
                    $advertisement
                );
            } catch (\Exception $e) {
                return $this->failResponse($e->getMessage());
            }
        });
    }

    /**
     * Mark advertisement as sold
     * 
     * Maps to: Published → Sold transition
     */
    public function markAsSold(
        Advertisement $advertisement,
        array $payload = []
    ): WorkflowActionResponseDTO {
        return DB::transaction(function () use ($advertisement, $payload) {
            try {
                $instance = $this->getOrCreateInstance($advertisement);
                $definition = $this->getWorkflowDefinition();

                $transition = $definition->transitions()
                    ->where('key', 'mark_sold')
                    ->firstOrFail();

                $oldState = $instance->currentState->key;

                $step = $this->workflowEngine->transition($instance, $transition, $payload);

                $instance->refresh();
                $this->syncAdvertisementStatus($advertisement, $instance);

                return $this->successResponse(
                    'Advertisement marked as sold successfully',
                    $oldState,
                    $instance->currentState->key,
                    $advertisement
                );
            } catch (\Exception $e) {
                return $this->failResponse($e->getMessage());
            }
        });
    }

    /**
     * Sync Advertisement status with WorkflowInstance state
     * 
     * This ensures the Advertisement.status field stays in sync
     * with the workflow instance state (for fast querying and backward compat)
     */
    protected function syncAdvertisementStatus(
        Advertisement $advertisement,
        WorkflowInstance $instance
    ): void {
        // Map workflow state key to Advertisement status enum
        $stateKeyToStatus = [
            'draft' => 'Draft',
            'pending_review' => 'PendingReview',
            'needs_correction' => 'NeedCorrection',
            'rejected' => 'Rejected',
            'approved' => 'Approved',
            'published' => 'Published',
            'paused' => 'Paused',
            'expired' => 'Expired',
            'sold' => 'Sold',
            'archived' => 'Archived',
            'deleted' => 'Deleted',
        ];

        $newStatus = $stateKeyToStatus[$instance->currentState->key] ?? 'Draft';

        // Use Enum if available
        try {
            $advertisement->status = \Modules\Advertisements\Enums\AdvertisementStatus::from($newStatus);
        } catch (\ValueError) {
            $advertisement->status = $newStatus;
        }

        $advertisement->workflow_instance_id = $instance->id;
        $advertisement->save();
    }

    /**
     * Build success response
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
        $response->advertisement = $advertisement->toArray();
        return $response;
    }

    /**
     * Build failure response
     */
    protected function failResponse(string $message): WorkflowActionResponseDTO
    {
        $response = new WorkflowActionResponseDTO();
        $response->success = false;
        $response->message = $message;
        return $response;
    }
}
