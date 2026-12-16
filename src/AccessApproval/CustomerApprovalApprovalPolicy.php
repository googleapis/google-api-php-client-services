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

class CustomerApprovalApprovalPolicy extends \Google\Model
{
  /**
   * Default value, defaults to
   * CONFIG_AND_METADATA_PERMISSION_RULE_READ_AND_WRITE if not set. This value
   * is not able to be configured by the user, do not use.
   */
  public const CONFIG_AND_METADATA_PERMISSION_RULE_CONFIG_AND_METADATA_PERMISSION_RULE_UNSPECIFIED = 'CONFIG_AND_METADATA_PERMISSION_RULE_UNSPECIFIED';
  /**
   * Both read and write accesses to config and metadata are eligible for policy
   * auto-approval. This value is used if the rule is not set and there is no
   * parent value to inherit.
   */
  public const CONFIG_AND_METADATA_PERMISSION_RULE_CONFIG_AND_METADATA_PERMISSION_RULE_READ_AND_WRITE = 'CONFIG_AND_METADATA_PERMISSION_RULE_READ_AND_WRITE';
  /**
   * Only read accesses to config and metadata are eligible for policy auto-
   * approval. Write accesses require customer approval.
   */
  public const CONFIG_AND_METADATA_PERMISSION_RULE_CONFIG_AND_METADATA_PERMISSION_RULE_READ_ONLY = 'CONFIG_AND_METADATA_PERMISSION_RULE_READ_ONLY';
  /**
   * Defer configuration to parent settings. This value is used if the rule is
   * not set and the parent has a value set to inherit.
   */
  public const CONFIG_AND_METADATA_PERMISSION_RULE_CONFIG_AND_METADATA_PERMISSION_RULE_INHERITED = 'CONFIG_AND_METADATA_PERMISSION_RULE_INHERITED';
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
   * Default value, defaults to CUSTOMER_DATA_PERMISSION_RULE_READ_AND_WRITE if
   * not set. This value is not able to be configured by the user, do not use.
   */
  public const CUSTOMER_DATA_PERMISSION_RULE_CUSTOMER_DATA_PERMISSION_RULE_UNSPECIFIED = 'CUSTOMER_DATA_PERMISSION_RULE_UNSPECIFIED';
  /**
   * Both read and write accesses to customer data are eligible for policy auto-
   * approval. This value is used if the rule is not set and there is no parent
   * value to inherit.
   */
  public const CUSTOMER_DATA_PERMISSION_RULE_CUSTOMER_DATA_PERMISSION_RULE_READ_AND_WRITE = 'CUSTOMER_DATA_PERMISSION_RULE_READ_AND_WRITE';
  /**
   * Only read accesses to customer data are eligible for policy auto-approval.
   * Write accesses require customer approval.
   */
  public const CUSTOMER_DATA_PERMISSION_RULE_CUSTOMER_DATA_PERMISSION_RULE_READ_ONLY = 'CUSTOMER_DATA_PERMISSION_RULE_READ_ONLY';
  /**
   * Accesses to customer data are not eligible for policy auto-approval. All
   * customer data accesses require customer approval.
   */
  public const CUSTOMER_DATA_PERMISSION_RULE_CUSTOMER_DATA_PERMISSION_RULE_NO_ACCESS = 'CUSTOMER_DATA_PERMISSION_RULE_NO_ACCESS';
  /**
   * Defer configuration to parent settings. This value is used if the rule is
   * not set and the parent has a value set to inherit.
   */
  public const CUSTOMER_DATA_PERMISSION_RULE_CUSTOMER_DATA_PERMISSION_RULE_INHERITED = 'CUSTOMER_DATA_PERMISSION_RULE_INHERITED';
  /**
   * Default value, defaults to JUSTIFICATION_BASED_APPROVAL_NOT_ENABLED if not
   * set. This value is not able to be configured by the user, do not use.
   */
  public const JUSTIFICATION_BASED_APPROVAL_POLICY_JUSTIFICATION_BASED_APPROVAL_POLICY_UNSPECIFIED = 'JUSTIFICATION_BASED_APPROVAL_POLICY_UNSPECIFIED';
  /**
   * Audit-only mode. All accesses are pre-approved instantly.
   */
  public const JUSTIFICATION_BASED_APPROVAL_POLICY_JUSTIFICATION_BASED_APPROVAL_ENABLED_ALL = 'JUSTIFICATION_BASED_APPROVAL_ENABLED_ALL';
  /**
   * Customer initiated support access reasons are pre-approved instantly. All
   * other accesses require customer approval.
   */
  public const JUSTIFICATION_BASED_APPROVAL_POLICY_JUSTIFICATION_BASED_APPROVAL_ENABLED_EXTERNAL_JUSTIFICATIONS = 'JUSTIFICATION_BASED_APPROVAL_ENABLED_EXTERNAL_JUSTIFICATIONS';
  /**
   * All access approval requests require customer approval. This is the default
   * value if the policy is not set.
   */
  public const JUSTIFICATION_BASED_APPROVAL_POLICY_JUSTIFICATION_BASED_APPROVAL_NOT_ENABLED = 'JUSTIFICATION_BASED_APPROVAL_NOT_ENABLED';
  /**
   * Defer configuration to parent settings. This is the default value if the
   * policy is not set and the parent has a value set.
   */
  public const JUSTIFICATION_BASED_APPROVAL_POLICY_JUSTIFICATION_BASED_APPROVAL_INHERITED = 'JUSTIFICATION_BASED_APPROVAL_INHERITED';
  /**
   * Optional. Permission Rule tiers governing Config and Metadata access
   * requests.
   *
   * @var string
   */
  public $configAndMetadataPermissionRule;
  /**
   * Optional. Controls whether Customer Data logs are governed by Metadata
   * rules or Customer Data rules.
   *
   * @var string
   */
  public $customerDataLogsPermissionRule;
  /**
   * Optional. Permission Rule tiers governing Customer Data access requests.
   *
   * @var string
   */
  public $customerDataPermissionRule;
  /**
   * Optional. Policy for approval based on the justification given.
   *
   * @var string
   */
  public $justificationBasedApprovalPolicy;

  /**
   * Optional. Permission Rule tiers governing Config and Metadata access
   * requests.
   *
   * Accepted values: CONFIG_AND_METADATA_PERMISSION_RULE_UNSPECIFIED,
   * CONFIG_AND_METADATA_PERMISSION_RULE_READ_AND_WRITE,
   * CONFIG_AND_METADATA_PERMISSION_RULE_READ_ONLY,
   * CONFIG_AND_METADATA_PERMISSION_RULE_INHERITED
   *
   * @param self::CONFIG_AND_METADATA_PERMISSION_RULE_* $configAndMetadataPermissionRule
   */
  public function setConfigAndMetadataPermissionRule($configAndMetadataPermissionRule)
  {
    $this->configAndMetadataPermissionRule = $configAndMetadataPermissionRule;
  }
  /**
   * @return self::CONFIG_AND_METADATA_PERMISSION_RULE_*
   */
  public function getConfigAndMetadataPermissionRule()
  {
    return $this->configAndMetadataPermissionRule;
  }
  /**
   * Optional. Controls whether Customer Data logs are governed by Metadata
   * rules or Customer Data rules.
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
   * Optional. Permission Rule tiers governing Customer Data access requests.
   *
   * Accepted values: CUSTOMER_DATA_PERMISSION_RULE_UNSPECIFIED,
   * CUSTOMER_DATA_PERMISSION_RULE_READ_AND_WRITE,
   * CUSTOMER_DATA_PERMISSION_RULE_READ_ONLY,
   * CUSTOMER_DATA_PERMISSION_RULE_NO_ACCESS,
   * CUSTOMER_DATA_PERMISSION_RULE_INHERITED
   *
   * @param self::CUSTOMER_DATA_PERMISSION_RULE_* $customerDataPermissionRule
   */
  public function setCustomerDataPermissionRule($customerDataPermissionRule)
  {
    $this->customerDataPermissionRule = $customerDataPermissionRule;
  }
  /**
   * @return self::CUSTOMER_DATA_PERMISSION_RULE_*
   */
  public function getCustomerDataPermissionRule()
  {
    return $this->customerDataPermissionRule;
  }
  /**
   * Optional. Policy for approval based on the justification given.
   *
   * Accepted values: JUSTIFICATION_BASED_APPROVAL_POLICY_UNSPECIFIED,
   * JUSTIFICATION_BASED_APPROVAL_ENABLED_ALL,
   * JUSTIFICATION_BASED_APPROVAL_ENABLED_EXTERNAL_JUSTIFICATIONS,
   * JUSTIFICATION_BASED_APPROVAL_NOT_ENABLED,
   * JUSTIFICATION_BASED_APPROVAL_INHERITED
   *
   * @param self::JUSTIFICATION_BASED_APPROVAL_POLICY_* $justificationBasedApprovalPolicy
   */
  public function setJustificationBasedApprovalPolicy($justificationBasedApprovalPolicy)
  {
    $this->justificationBasedApprovalPolicy = $justificationBasedApprovalPolicy;
  }
  /**
   * @return self::JUSTIFICATION_BASED_APPROVAL_POLICY_*
   */
  public function getJustificationBasedApprovalPolicy()
  {
    return $this->justificationBasedApprovalPolicy;
  }
}

// Adding a class alias for backwards compatibility with the previous class name.
class_alias(CustomerApprovalApprovalPolicy::class, 'Google_Service_AccessApproval_CustomerApprovalApprovalPolicy');
