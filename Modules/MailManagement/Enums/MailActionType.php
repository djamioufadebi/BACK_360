<?php

namespace Modules\MailManagement\Enums;

enum MailActionType: string
{
    // Actions générales sur le courrier
    case CREATED = 'mail_created';
    case UPDATED = 'mail_updated';
    case ARCHIVED = 'mail_archived';
    case DELETED = 'mail_deleted';
    case READ_STATUS_CHANGED = 'mail_read_status_changed';
    case CLOSED = 'mail_closed';
    case COMPLETED = 'mail_completed';
    case RETURNED_FOR_CORRECTION = 'mail_returned_for_correction';
    case RETURNED = 'mail_returned';
    case RETURNED_TO_PRECIDENT = 'mail_returned_to_president';
    case FORWARD_STORED = 'mail_forward_stored';

    case ASSIGNED = 'mail_assigned';
    case REASSIGNED = 'mail_reassigned';
    case UNASSIGNED = 'mail_unassigned';
    case ASSIGNMENT_UPDATED = 'mail_assignment_updated';

    case TREATMENT_FORWARDED = 'mail_treatment_forwarded';
    case TREATMENT_RETURNED = 'mail_treatment_returned';
    case TREATMENT_VALIDATED = 'mail_treatment_validated';

    case PROCESSING_STARTED = 'mail_processing_started';
    case PROCESSED = 'mail_processed';
    case COMMENT_ADDED = 'mail_comment_added';
    case COMMENT_DELETED = 'mail_comment_deleted';
    case FORWARDED = 'mail_forwarded';
    case TREATMENT_STORED = 'mail_treatment_stored';
    case COMMENT_STORED = 'mail_comment_stored';
    case PROCESSING_UPDATED = 'mail_processing_updated';
    case PROCESSING_COMPLETED = 'mail_processing_completed';
    case PROCESSING_CANCELLED = 'mail_processing_cancelled';
    case VALIDATED = 'mail_validated';
    case SENT = 'mail_sent';
    case REPLY_LINKED = 'mail_reply_linked';
    case UPDATED_REPLY_LINKED = 'mail_updated_reply_linked';
    case CANCELED_SENT = 'mail_canceled_sent';
    case FINALIZED = 'mail_finalized';
    case ATTACHMENTS_ADDED = 'mail_attachments_added';

}