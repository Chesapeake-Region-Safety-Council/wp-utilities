<?php
declare(strict_types=1);

namespace CRSC\WPUtilities\Salesforce\Models;

use CRSC\WPUtilities\Salesforce\Salesforce as ModelsSalesforce;

/**
 * ContentDocumentLink Salesforce Model
 *
 * Shares a file (ContentDocument) with a record, user, group or library. A linked file shows in the record's
 * Files related list; linked to an EmailMessage it shows as one of the email's attachments.
 *
 * SOQL on ContentDocumentLink must filter on ContentDocumentId or LinkedEntityId.
 */
class ContentDocumentLink extends ModelsSalesforce {
	public const string OBJECT_NAME            = 'ContentDocumentLink';
	public const string FIELD_CONTENT_DOCUMENT = 'ContentDocumentId';
	public const string FIELD_LINKED_ENTITY    = 'LinkedEntityId';
	public const string FIELD_SHARE_TYPE       = 'ShareType';
	public const string FIELD_VISIBILITY       = 'Visibility';

	// ShareType picklist API values.
	public const string SHARE_TYPE_VIEWER       = 'V';
	public const string SHARE_TYPE_COLLABORATOR = 'C';
	public const string SHARE_TYPE_INFERRED     = 'I';

	// Visibility picklist API values.
	public const string VISIBILITY_ALL_USERS      = 'AllUsers';
	public const string VISIBILITY_INTERNAL_USERS = 'InternalUsers';
	public const string VISIBILITY_SHARED_USERS   = 'SharedUsers';
}
