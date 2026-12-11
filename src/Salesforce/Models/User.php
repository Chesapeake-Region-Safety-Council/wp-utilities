<?php
declare(strict_types=1);

namespace CRSC\WPUtilities\Salesforce\Models;

use CRSC\WPUtilities\Salesforce\Salesforce as ModelsSalesforce;

/**
 * User Salesforce Model
 *
 * A person who can log in to the org. UserType "Standard" users hold a full Salesforce or Salesforce Platform
 * license; the other types are portal, community, guest and automated users.
 */
class User extends ModelsSalesforce {
	public const string OBJECT_NAME     = 'User';
	public const string FIELD_EMAIL     = 'Email';
	public const string FIELD_USERNAME  = 'Username';
	public const string FIELD_IS_ACTIVE = 'IsActive';
	public const string FIELD_USER_TYPE = 'UserType';
	public const string FIELD_PROFILE   = 'ProfileId';
	public const string FIELD_CONTACT   = 'ContactId';

	// UserType picklist API values.
	public const string USER_TYPE_STANDARD          = 'Standard';
	public const string USER_TYPE_POWER_PARTNER     = 'PowerPartner';
	public const string USER_TYPE_POWER_CUSTOMER    = 'PowerCustomerSuccess';
	public const string USER_TYPE_CUSTOMER_PORTAL   = 'CustomerSuccess';
	public const string USER_TYPE_CSP_LITE_PORTAL   = 'CspLitePortal';
	public const string USER_TYPE_GUEST             = 'Guest';
	public const string USER_TYPE_AUTOMATED_PROCESS = 'AutomatedProcess';
}
