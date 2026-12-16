<?php
/*
 * Copyright 2014 Google Inc.
 *
 * Licensed under the Apache License, Version 2.0 (the "License"); you may not
 * use this file except in compliance with the License. You may obtain a copy of
 * the License at
 *
 * http://www.apache.org/licenses/LICENSE-2.0
 *
 * Unless required by applicable law or agreed to in writing, software
 * distributed under the License is distributed on an "AS IS" BASIS, WITHOUT
 * WARRANTIES OR CONDITIONS OF ANY KIND, either express or implied. See the
 * License for the specific language governing permissions and limitations under
 * the License.
 */

namespace Google\Service\AccessApproval;

class DataAccessPermissionRules extends \Google\Model
{
  /**
   * Default value, defaults to CUSTOMER_DATA_LOGS_PERMISSION_RULE_METADATA if
   * not set. This value is not able to be configured by the user, do not use.
   */
  public const CUSTOMER_DATA_LOGS_PERMISSION_RULE_CUSTOMER_DATA_LOGS_PERMISSION_RULE_UNSPECIFIED = 'CUSTOMER_DATA_LOGS_PERMISSION_RULE_UNSPECIFIED';
  /**
   * Accesses to customer data logs are governed by the Customer Data rule
   * (CustomerDataPermissionRule). In hierarchy evaluation, this is stricter
   * than the Metadata rule.
   */
  public const CUSTOMER_DATA_LOGS_PERMISSION_RULE_CUSTOMER_DATA_LOGS_PERMISSION_RULE_CUSTOMER_DATA = 'CUSTOMER_DATA_LOGS_PERMISSION_RULE_CUSTOMER_DATA';
  /**
   * Accesses to customer data logs are governed by the Config and Metadata rule
   * (ConfigAndMetadataPermissionRule). This value is used if the rule is not
   * set and there is no parent value to inherit.
   */
  public const CUSTOMER_DATA_LOGS_PERMISSION_RULE_CUSTOMER_DATA_LOGS_PERMISSION_RULE_METADATA = 'CUSTOMER_DATA_LOGS_PERMISSION_RULE_METADATA';
  /**
   * Default value, do not use.
   */
  public const CUSTOMER_DATA_RULE_CUSTOMER_DATA_RULE_UNSPECIFIED = 'CUSTOMER_DATA_RULE_UNSPECIFIED';
  /**
   * Write (and read) access to customer data.
   */
  public const CUSTOMER_DATA_RULE_CUSTOMER_DATA_RULE_WRITE = 'CUSTOMER_DATA_RULE_WRITE';
  /**
   * Read-only access to customer data.
   */
  public const CUSTOMER_DATA_RULE_CUSTOMER_DATA_RULE_READ = 'CUSTOMER_DATA_RULE_READ';
  /**
   * No access to customer data.
   */
  public const CUSTOMER_DATA_RULE_CUSTOMER_DATA_RULE_NONE = 'CUSTOMER_DATA_RULE_NONE';
  /**
   * Default value, do not use.
   */
  public const METADATA_RULE_METADATA_RULE_UNSPECIFIED = 'METADATA_RULE_UNSPECIFIED';
  /**
   * Write (and read) access to config and metadata.
   */
  public const METADATA_RULE_METADATA_RULE_WRITE = 'METADATA_RULE_WRITE';
  /**
   * Read-only access to config and metadata.
   */
  public const METADATA_RULE_METADATA_RULE_READ = 'METADATA_RULE_READ';
  /**
   * No access to config and metadata.
   */
  public const METADATA_RULE_METADATA_RULE_NONE = 'METADATA_RULE_NONE';
  /**
   * Optional. Permission rule governing Customer Data Logs access requests.
   *
   * @var string
   */
  public $customerDataLogsPermissionRule;
  /**
   * Optional. Permission rule for accessing customer data on an access ticket
   * or request.
   *
   * @var string
   */
  public $customerDataRule;
  /**
   * Optional. Permission rule for accessing config and metadata on an access
   * ticket or request.
   *
   * @var string
   */
  public $metadataRule;

  /**
   * Optional. Permission rule governing Customer Data Logs access requests.
   *
   * Accepted values: CUSTOMER_DATA_LOGS_PERMISSION_RULE_UNSPECIFIED,
   * CUSTOMER_DATA_LOGS_PERMISSION_RULE_CUSTOMER_DATA,
   * CUSTOMER_DATA_LOGS_PERMISSION_RULE_METADATA
   *
   * @param self::CUSTOMER_DATA_LOGS_PERMISSION_RULE_* $customerDataLogsPermissionRule
   */
  public function setCustomerDataLogsPermissionRule($customerDataLogsPermissionRule)
  {
    $this->customerDataLogsPermissionRule = $customerDataLogsPermissionRule;
  }
  /**
   * @return self::CUSTOMER_DATA_LOGS_PERMISSION_RULE_*
   */
  public function getCustomerDataLogsPermissionRule()
  {
    return $this->customerDataLogsPermissionRule;
  }
  /**
   * Optional. Permission rule for accessing customer data on an access ticket
   * or request.
   *
   * Accepted values: CUSTOMER_DATA_RULE_UNSPECIFIED, CUSTOMER_DATA_RULE_WRITE,
   * CUSTOMER_DATA_RULE_READ, CUSTOMER_DATA_RULE_NONE
   *
   * @param self::CUSTOMER_DATA_RULE_* $customerDataRule
   */
  public function setCustomerDataRule($customerDataRule)
  {
    $this->customerDataRule = $customerDataRule;
  }
  /**
   * @return self::CUSTOMER_DATA_RULE_*
   */
  public function getCustomerDataRule()
  {
    return $this->customerDataRule;
  }
  /**
   * Optional. Permission rule for accessing config and metadata on an access
   * ticket or request.
   *
   * Accepted values: METADATA_RULE_UNSPECIFIED, METADATA_RULE_WRITE,
   * METADATA_RULE_READ, METADATA_RULE_NONE
   *
   * @param self::METADATA_RULE_* $metadataRule
   */
  public function setMetadataRule($metadataRule)
  {
    $this->metadataRule = $metadataRule;
  }
  /**
   * @return self::METADATA_RULE_*
   */
  public function getMetadataRule()
  {
    return $this->metadataRule;
  }
}

// Adding a class alias for backwards compatibility with the previous class name.
class_alias(DataAccessPermissionRules::class, 'Google_Service_AccessApproval_DataAccessPermissionRules');
