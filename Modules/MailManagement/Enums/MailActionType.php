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

    // Actions liées à l'affectation
    case ASSIGNED = 'mail_assigned';
    case REASSIGNED = 'mail_reassigned';
    case UNASSIGNED = 'mail_unassigned';
    case ASSIGNMENT_UPDATED = 'mail_assignment_updated';

    // Actions de traitement par l'utilisateur affecté
    case PROCESSING_STARTED = 'mail_processing_started';
    case PROCESSED = 'mail_processed';
    case COMMENT_ADDED = 'mail_comment_added';
    case FORWARDED = 'mail_forwarded';
}