<?php
declare(strict_types=1);

namespace CRSC\WPUtilities\Salesforce\Models;

use CRSC\WPUtilities\Salesforce\Salesforce as ModelsSalesforce;

/**
 * EmailMessageRelation Salesforce Model
 */
class EmailMessageRelation extends ModelsSalesforce {
	public const string OBJECT_NAME = 'EmailMessageRelation';
	public const string FIELD_EMAIL_MESSAGE    = 'EmailMessageId';
	public const string FIELD_RELATION         = 'RelationId';
	public const string FIELD_RELATION_TYPE    = 'RelationType';
	public const string FIELD_RELATION_ADDRESS = 'RelationAddress';

	// RelationType picklist API values.
	public const string RELATION_TYPE_TO    = 'ToAddress';
	public const string RELATION_TYPE_CC    = 'CcAddress';
	public const string RELATION_TYPE_BCC   = 'BccAddress';√
	public const string RELATION_TYPE_FROM  = 'FromAddress';
	public const string RELATION_TYPE_OTHER = 'OtherAddress';
}
