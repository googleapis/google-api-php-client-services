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

namespace Google\Service\DisplayVideo;

class CategoryAssignedTargetingOptionDetails extends \Google\Model
{
  /**
   * The exclusion status is unspecified.
   */
  public const EXCLUSION_STATUS_CATEGORY_EXCLUSION_STATUS_UNSPECIFIED = 'CATEGORY_EXCLUSION_STATUS_UNSPECIFIED';
  /**
   * The category can be excluded.
   */
  public const EXCLUSION_STATUS_CATEGORY_EXCLUSION_STATUS_ALLOWED = 'CATEGORY_EXCLUSION_STATUS_ALLOWED';
  /**
   * The category is deprecated for exclusion and will be disallowed in the
   * future.
   */
  public const EXCLUSION_STATUS_CATEGORY_EXCLUSION_STATUS_DEPRECATED = 'CATEGORY_EXCLUSION_STATUS_DEPRECATED';
  /**
   * The category cannot be excluded.
   */
  public const EXCLUSION_STATUS_CATEGORY_EXCLUSION_STATUS_NOT_ALLOWED = 'CATEGORY_EXCLUSION_STATUS_NOT_ALLOWED';
  /**
   * Output only. The display name of the category.
   *
   * @var string
   */
  public $displayName;
  /**
   * Output only. The exclusion status of the category.
   *
   * @var string
   */
  public $exclusionStatus;
  /**
   * Indicates if this option is being negatively targeted.
   *
   * @var bool
   */
  public $negative;
  /**
   * Required. The targeting_option_id field when targeting_type is
   * `TARGETING_TYPE_CATEGORY`.
   *
   * @var string
   */
  public $targetingOptionId;

  /**
   * Output only. The display name of the category.
   *
   * @param string $displayName
   */
  public function setDisplayName($displayName)
  {
    $this->displayName = $displayName;
  }
  /**
   * @return string
   */
  public function getDisplayName()
  {
    return $this->displayName;
  }
  /**
   * Output only. The exclusion status of the category.
   *
   * Accepted values: CATEGORY_EXCLUSION_STATUS_UNSPECIFIED,
   * CATEGORY_EXCLUSION_STATUS_ALLOWED, CATEGORY_EXCLUSION_STATUS_DEPRECATED,
   * CATEGORY_EXCLUSION_STATUS_NOT_ALLOWED
   *
   * @param self::EXCLUSION_STATUS_* $exclusionStatus
   */
  public function setExclusionStatus($exclusionStatus)
  {
    $this->exclusionStatus = $exclusionStatus;
  }
  /**
   * @return self::EXCLUSION_STATUS_*
   */
  public function getExclusionStatus()
  {
    return $this->exclusionStatus;
  }
  /**
   * Indicates if this option is being negatively targeted.
   *
   * @param bool $negative
   */
  public function setNegative($negative)
  {
    $this->negative = $negative;
  }
  /**
   * @return bool
   */
  public function getNegative()
  {
    return $this->negative;
  }
  /**
   * Required. The targeting_option_id field when targeting_type is
   * `TARGETING_TYPE_CATEGORY`.
   *
   * @param string $targetingOptionId
   */
  public function setTargetingOptionId($targetingOptionId)
  {
    $this->targetingOptionId = $targetingOptionId;
  }
  /**
   * @return string
   */
  public function getTargetingOptionId()
  {
    return $this->targetingOptionId;
  }
}

// Adding a class alias for backwards compatibility with the previous class name.
class_alias(CategoryAssignedTargetingOptionDetails::class, 'Google_Service_DisplayVideo_CategoryAssignedTargetingOptionDetails');
