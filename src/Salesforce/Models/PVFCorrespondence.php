<?php
declare(strict_types=1);

namespace CRSC\WPUtilities\Salesforce\Models;

use CRSC\WPUtilities\Salesforce\Salesforce as ModelsSalesforce;

/**
 * Salesforce model for PVF email correspondence between students and coordinators.
 */
class PVFCorrespondence extends ModelsSalesforce {

	public const string OBJECT_NAME = 'PVFCorrespondence__c';
	public const string FIELD_CLASS_REGISTRATION = 'ClassRegistration__c';
	public const string FIELD_STUDENT = 'Student__c';
	public const string FIELD_CONVERSATION_ID = 'ConversationID__c';
	public const string FIELD_EMAIL_SUBJECT = 'EmailSubject__c';
	public const string FIELD_INTERNET_MESSAGE_ID = 'InternetMessageID__c';
	public const string FIELD_MAILBOX_EMAIL = 'MailboxEmail__c';
	public const string FIELD_MESSAGE_DATE = 'MessageDate__c';
	public const string FIELD_MICROSOFT_GRAPH_MESSAGE_ID = 'MicrosoftGraphMessageID__c';
	public const string FIELD_OUTLOOK_EMAIL_LINK = 'OutlookEmailLink__c';
	public const string FIELD_PARENT_MESSAGE_ID = 'ParentMessageId__c';
	public const string FIELD_SENDER_EMAIL = 'SenderEmail__c';
}
