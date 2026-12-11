<?php
declare(strict_types=1);

namespace CRSC\WPUtilities\Salesforce\Models;

use CRSC\WPUtilities\Salesforce\Salesforce as ModelsSalesforce;

/**
 * ContentVersion Salesforce Model
 *
 * A version of a file in Salesforce Files. Inserting a ContentVersion without a ContentDocumentId uploads a new
 * file: Salesforce creates its ContentDocument (which can't be created directly) and returns the new
 * ContentDocumentId on the version. Share the file with records through ContentDocumentLink, or set
 * FirstPublishLocationId on insert to link it to one record immediately.
 */
class ContentVersion extends ModelsSalesforce {
	public const string OBJECT_NAME                  = 'ContentVersion';
	public const string FIELD_CONTENT_DOCUMENT       = 'ContentDocumentId';
	public const string FIELD_TITLE                  = 'Title';
	public const string FIELD_DESCRIPTION            = 'Description';
	public const string FIELD_PATH_ON_CLIENT         = 'PathOnClient';
	public const string FIELD_VERSION_DATA           = 'VersionData';
	public const string FIELD_FIRST_PUBLISH_LOCATION = 'FirstPublishLocationId';
	public const string FIELD_REASON_FOR_CHANGE      = 'ReasonForChange';
	public const string FIELD_CONTENT_LOCATION       = 'ContentLocation';
	public const string FIELD_CONTENT_URL            = 'ContentUrl';
	public const string FIELD_CONTENT_MODIFIED_DATE  = 'ContentModifiedDate';
	public const string FIELD_ORIGIN                 = 'Origin';
	public const string FIELD_OWNER                  = 'OwnerId';
	public const string FIELD_SHARING_OPTION         = 'SharingOption';
	public const string FIELD_SHARING_PRIVACY        = 'SharingPrivacy';
	public const string FIELD_IS_MAJOR_VERSION       = 'IsMajorVersion';
	public const string FIELD_IS_LATEST              = 'IsLatest';
	public const string FIELD_FILE_TYPE              = 'FileType';
	public const string FIELD_FILE_EXTENSION         = 'FileExtension';
	public const string FIELD_CONTENT_SIZE           = 'ContentSize';
	public const string FIELD_CHECKSUM               = 'Checksum';
	public const string FIELD_VERSION_NUMBER         = 'VersionNumber';
	public const string FIELD_NETWORK                = 'NetworkId';

	// Text field limits from describe().
	public const int MAX_LENGTH_TITLE          = 255;
	public const int MAX_LENGTH_DESCRIPTION    = 1000;
	public const int MAX_LENGTH_PATH_ON_CLIENT = 500;

	// ContentLocation picklist API values.
	public const string CONTENT_LOCATION_SALESFORCE = 'S';
	public const string CONTENT_LOCATION_EXTERNAL   = 'E';
	public const string CONTENT_LOCATION_SOCIAL     = 'L';

	// Origin picklist API values.
	public const string ORIGIN_CONTENT = 'C';
	public const string ORIGIN_CHATTER = 'H';

	// SharingOption picklist API values.
	public const string SHARING_OPTION_ALLOWED    = 'A';
	public const string SHARING_OPTION_RESTRICTED = 'R';

	// SharingPrivacy picklist API values.
	public const string SHARING_PRIVACY_NONE         = 'N';
	public const string SHARING_PRIVACY_PRIVATE_USER = 'P';
}
