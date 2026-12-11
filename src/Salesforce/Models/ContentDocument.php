<?php
declare(strict_types=1);

namespace CRSC\WPUtilities\Salesforce\Models;

use CRSC\WPUtilities\Salesforce\Salesforce as ModelsSalesforce;

/**
 * ContentDocument Salesforce Model
 *
 * A file in Salesforce Files. ContentDocument can't be created through the API: insert a ContentVersion and
 * Salesforce creates the document. Deleting a ContentDocument deletes all of its versions and links.
 */
class ContentDocument extends ModelsSalesforce {
	public const string OBJECT_NAME                    = 'ContentDocument';
	public const string FIELD_TITLE                    = 'Title';
	public const string FIELD_DESCRIPTION              = 'Description';
	public const string FIELD_LATEST_PUBLISHED_VERSION = 'LatestPublishedVersionId';
	public const string FIELD_PARENT                   = 'ParentId';
	public const string FIELD_OWNER                    = 'OwnerId';
	public const string FIELD_FILE_TYPE                = 'FileType';
	public const string FIELD_FILE_EXTENSION           = 'FileExtension';
	public const string FIELD_CONTENT_SIZE             = 'ContentSize';
	public const string FIELD_CONTENT_MODIFIED_DATE    = 'ContentModifiedDate';
	public const string FIELD_PUBLISH_STATUS           = 'PublishStatus';
	public const string FIELD_SHARING_OPTION           = 'SharingOption';
	public const string FIELD_SHARING_PRIVACY          = 'SharingPrivacy';
	public const string FIELD_IS_ARCHIVED              = 'IsArchived';
	public const string FIELD_IS_INTERNAL_ONLY         = 'IsInternalOnly';
	public const string FIELD_CONTENT_ASSET            = 'ContentAssetId';

	// PublishStatus picklist API values.
	public const string PUBLISH_STATUS_UPLOAD_INTERRUPTED = 'U';
	public const string PUBLISH_STATUS_PUBLIC             = 'P';
	public const string PUBLISH_STATUS_PERSONAL_LIBRARY   = 'R';
}
