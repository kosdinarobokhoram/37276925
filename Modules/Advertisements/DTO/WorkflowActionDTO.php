<?php

namespace Modules\Advertisements\DTO;

/**
 * Submit Advertisement DTO
 */
class SubmitAdvertisementDTO extends BaseDTO
{
    public ?string $reason = null;
    public ?array $metadata = null;
}

/**
 * Approve Advertisement DTO
 */
class ApproveAdvertisementDTO extends BaseDTO
{
    public string $reason = '';
    public ?string $comment = null;
    public ?array $attachments = null;
    public ?array $metadata = null;
}

/**
 * Reject Advertisement DTO
 */
class RejectAdvertisementDTO extends BaseDTO
{
    public string $reason = '';
    public string $description = '';
    public ?array $attachments = null;
    public ?array $metadata = null;
}

/**
 * Correction Request DTO
 */
class CorrectionRequestDTO extends BaseDTO
{
    public string $reason = '';
    public string $description = '';
    public ?array $fields_to_correct = null;
    public ?array $attachments = null;
    public ?array $metadata = null;
}

/**
 * Publish Advertisement DTO
 */
class PublishAdvertisementDTO extends BaseDTO
{
    public ?string $reason = null;
    public ?string $comment = null;
    public ?array $metadata = null;
}

/**
 * Pause Advertisement DTO
 */
class PauseAdvertisementDTO extends BaseDTO
{
    public ?string $reason = null;
    public ?string $comment = null;
    public ?array $metadata = null;
}

/**
 * Resume Advertisement DTO
 */
class ResumeAdvertisementDTO extends BaseDTO
{
    public ?string $reason = null;
    public ?string $comment = null;
    public ?array $metadata = null;
}

/**
 * Archive Advertisement DTO
 */
class ArchiveAdvertisementDTO extends BaseDTO
{
    public ?string $reason = null;
    public ?string $comment = null;
    public ?array $metadata = null;
}

/**
 * Restore Advertisement DTO
 */
class RestoreAdvertisementDTO extends BaseDTO
{
    public ?string $restore_to_state = 'Draft';
    public ?string $reason = null;
    public ?string $comment = null;
    public ?array $metadata = null;
}

/**
 * Mark As Sold DTO
 */
class MarkAsSoldDTO extends BaseDTO
{
    public ?string $reason = null;
    public ?string $comment = null;
    public ?array $metadata = null;
}

/**
 * Workflow Action Response DTO
 */
class WorkflowActionResponseDTO extends BaseDTO
{
    public bool $success = false;
    public string $message = '';
    public ?string $old_state = null;
    public ?string $new_state = null;
    public ?array $advertisement = null;
    public ?array $errors = null;
}
