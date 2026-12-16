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

namespace Google\Service\SA360;

class GoogleAdsSearchads360V26ErrorsIncompatibleCloGoalsErrorDetails extends \Google\Model
{
  /**
   * Not specified.
   */
  public const CLO_GOAL_SUB_TYPE1_UNSPECIFIED = 'UNSPECIFIED';
  /**
   * Used for return value only. Represents value unknown in this version.
   */
  public const CLO_GOAL_SUB_TYPE1_UNKNOWN = 'UNKNOWN';
  /**
   * New customer acquisition value.
   */
  public const CLO_GOAL_SUB_TYPE1_NEW_CUSTOMER_ACQUISITION_VALUE = 'NEW_CUSTOMER_ACQUISITION_VALUE';
  /**
   * New customer acquisition only.
   */
  public const CLO_GOAL_SUB_TYPE1_NEW_CUSTOMER_ACQUISITION_ONLY = 'NEW_CUSTOMER_ACQUISITION_ONLY';
  /**
   * Customer retention value.
   */
  public const CLO_GOAL_SUB_TYPE1_CUSTOMER_RETENTION_VALUE = 'CUSTOMER_RETENTION_VALUE';
  /**
   * Customer retention only.
   */
  public const CLO_GOAL_SUB_TYPE1_CUSTOMER_RETENTION_ONLY = 'CUSTOMER_RETENTION_ONLY';
  /**
   * Prospecting.
   */
  public const CLO_GOAL_SUB_TYPE1_PROSPECTING = 'PROSPECTING';
  /**
   * Loyalty retention value.
   */
  public const CLO_GOAL_SUB_TYPE1_LOYALTY_RETENTION_VALUE = 'LOYALTY_RETENTION_VALUE';
  /**
   * Loyalty retention benefits.
   */
  public const CLO_GOAL_SUB_TYPE1_LOYALTY_RETENTION_BENEFITS = 'LOYALTY_RETENTION_BENEFITS';
  /**
   * Not specified.
   */
  public const CLO_GOAL_SUB_TYPE2_UNSPECIFIED = 'UNSPECIFIED';
  /**
   * Used for return value only. Represents value unknown in this version.
   */
  public const CLO_GOAL_SUB_TYPE2_UNKNOWN = 'UNKNOWN';
  /**
   * New customer acquisition value.
   */
  public const CLO_GOAL_SUB_TYPE2_NEW_CUSTOMER_ACQUISITION_VALUE = 'NEW_CUSTOMER_ACQUISITION_VALUE';
  /**
   * New customer acquisition only.
   */
  public const CLO_GOAL_SUB_TYPE2_NEW_CUSTOMER_ACQUISITION_ONLY = 'NEW_CUSTOMER_ACQUISITION_ONLY';
  /**
   * Customer retention value.
   */
  public const CLO_GOAL_SUB_TYPE2_CUSTOMER_RETENTION_VALUE = 'CUSTOMER_RETENTION_VALUE';
  /**
   * Customer retention only.
   */
  public const CLO_GOAL_SUB_TYPE2_CUSTOMER_RETENTION_ONLY = 'CUSTOMER_RETENTION_ONLY';
  /**
   * Prospecting.
   */
  public const CLO_GOAL_SUB_TYPE2_PROSPECTING = 'PROSPECTING';
  /**
   * Loyalty retention value.
   */
  public const CLO_GOAL_SUB_TYPE2_LOYALTY_RETENTION_VALUE = 'LOYALTY_RETENTION_VALUE';
  /**
   * Loyalty retention benefits.
   */
  public const CLO_GOAL_SUB_TYPE2_LOYALTY_RETENTION_BENEFITS = 'LOYALTY_RETENTION_BENEFITS';
  /**
   * The first incompatible customer lifecycle optimization goal sub type.
   *
   * @var string
   */
  public $cloGoalSubType1;
  /**
   * The second incompatible customer lifecycle optimization goal sub type.
   *
   * @var string
   */
  public $cloGoalSubType2;

  /**
   * The first incompatible customer lifecycle optimization goal sub type.
   *
   * Accepted values: UNSPECIFIED, UNKNOWN, NEW_CUSTOMER_ACQUISITION_VALUE,
   * NEW_CUSTOMER_ACQUISITION_ONLY, CUSTOMER_RETENTION_VALUE,
   * CUSTOMER_RETENTION_ONLY, PROSPECTING, LOYALTY_RETENTION_VALUE,
   * LOYALTY_RETENTION_BENEFITS
   *
   * @param self::CLO_GOAL_SUB_TYPE1_* $cloGoalSubType1
   */
  public function setCloGoalSubType1($cloGoalSubType1)
  {
    $this->cloGoalSubType1 = $cloGoalSubType1;
  }
  /**
   * @return self::CLO_GOAL_SUB_TYPE1_*
   */
  public function getCloGoalSubType1()
  {
    return $this->cloGoalSubType1;
  }
  /**
   * The second incompatible customer lifecycle optimization goal sub type.
   *
   * Accepted values: UNSPECIFIED, UNKNOWN, NEW_CUSTOMER_ACQUISITION_VALUE,
   * NEW_CUSTOMER_ACQUISITION_ONLY, CUSTOMER_RETENTION_VALUE,
   * CUSTOMER_RETENTION_ONLY, PROSPECTING, LOYALTY_RETENTION_VALUE,
   * LOYALTY_RETENTION_BENEFITS
   *
   * @param self::CLO_GOAL_SUB_TYPE2_* $cloGoalSubType2
   */
  public function setCloGoalSubType2($cloGoalSubType2)
  {
    $this->cloGoalSubType2 = $cloGoalSubType2;
  }
  /**
   * @return self::CLO_GOAL_SUB_TYPE2_*
   */
  public function getCloGoalSubType2()
  {
    return $this->cloGoalSubType2;
  }
}

// Adding a class alias for backwards compatibility with the previous class name.
class_alias(GoogleAdsSearchads360V26ErrorsIncompatibleCloGoalsErrorDetails::class, 'Google_Service_SA360_GoogleAdsSearchads360V26ErrorsIncompatibleCloGoalsErrorDetails');
