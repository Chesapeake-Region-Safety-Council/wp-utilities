<?php
declare(strict_types=1);

namespace CRSC\WPUtilities\Salesforce\Models;

use CRSC\WPUtilities\Salesforce\Salesforce as ModelsSalesforce;

/**
 * EmailMessage Salesforce Model
 */
class EmailMessage extends ModelsSalesforce {
	public const string OBJECT_NAME = 'EmailMessage';
	public const string FIELD_SUBJECT                  = 'Subject';
	public const string FIELD_FROM_ADDRESS             = 'FromAddress';
	public const string FIELD_FROM_NAME                = 'FromName';
	public const string FIELD_TO_ADDRESS               = 'ToAddress';
	public const string FIELD_CC_ADDRESS               = 'CcAddress';
	public const string FIELD_BCC_ADDRESS              = 'BccAddress';
	public const string FIELD_TEXT_BODY                = 'TextBody';
	public const string FIELD_HTML_BODY                = 'HtmlBody';
	public const string FIELD_HEADERS                  = 'Headers';
	public const string FIELD_MESSAGE_DATE             = 'MessageDate';
	public const string FIELD_INCOMING                 = 'Incoming';
	public const string FIELD_STATUS                   = 'Status';
	public const string FIELD_RELATED_TO_ID            = 'RelatedToId';
	public const string FIELD_MESSAGE_IDENTIFIER       = 'MessageIdentifier';
	public const string FIELD_THREAD_IDENTIFIER        = 'ThreadIdentifier';
	public const string FIELD_CLIENT_THREAD_IDENTIFIER = 'ClientThreadIdentifier';
	public const string FIELD_REPLY_TO_EMAIL_MESSAGE   = 'ReplyToEmailMessageId';
	public const string FIELD_FROM_ID                  = 'FromId';
	public const string FIELD_IS_CLIENT_MANAGED        = 'IsClientManaged';

	// Text field limits from describe(). Values longer than these are rejected by the API.
	public const int MAX_LENGTH_SUBJECT    = 3000;
	public const int MAX_LENGTH_ADDRESS    = 4000;
	public const int MAX_LENGTH_BODY       = 131072;
	public const int MAX_LENGTH_HEADERS    = 32000;
	public const int MAX_LENGTH_IDENTIFIER = 765;

	// Status picklist API values.
	public const string STATUS_NEW       = '0';
	public const string STATUS_READ      = '1';
	public const string STATUS_REPLIED   = '2';
	public const string STATUS_SENT      = '3';
	public const string STATUS_FORWARDED = '4';
	public const string STATUS_DRAFT     = '5';
}
