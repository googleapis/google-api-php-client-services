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

class CustomListAssignedTargetingOptionDetails extends \Google\Model
{
  /**
   * Default value when type is not specified or is unknown.
   */
  public const CUSTOM_LIST_TYPE_CUSTOM_LIST_TYPE_UNSPECIFIED = 'CUSTOM_LIST_TYPE_UNSPECIFIED';
  /**
   * Custom affinity type custom list.
   */
  public const CUSTOM_LIST_TYPE_CUSTOM_LIST_TYPE_CUSTOM_AFFINITY = 'CUSTOM_LIST_TYPE_CUSTOM_AFFINITY';
  /**
   * Custom intent type custom list.
   */
  public const CUSTOM_LIST_TYPE_CUSTOM_LIST_TYPE_CUSTOM_INTENT = 'CUSTOM_LIST_TYPE_CUSTOM_INTENT';
  /**
   * Required. Id of the custom list.
   *
   * @var string
   */
  public $customListId;
  /**
   * Required. The type of the custom list.
   *
   * @var string
   */
  public $customListType;

  /**
   * Required. Id of the custom list.
   *
   * @param string $customListId
   */
  public function setCustomListId($customListId)
  {
    $this->customListId = $customListId;
  }
  /**
   * @return string
   */
  public function getCustomListId()
  {
    return $this->customListId;
  }
  /**
   * Required. The type of the custom list.
   *
   * Accepted values: CUSTOM_LIST_TYPE_UNSPECIFIED,
   * CUSTOM_LIST_TYPE_CUSTOM_AFFINITY, CUSTOM_LIST_TYPE_CUSTOM_INTENT
   *
   * @param self::CUSTOM_LIST_TYPE_* $customListType
   */
  public function setCustomListType($customListType)
  {
    $this->customListType = $customListType;
  }
  /**
   * @return self::CUSTOM_LIST_TYPE_*
   */
  public function getCustomListType()
  {
    return $this->customListType;
  }
}

// Adding a class alias for backwards compatibility with the previous class name.
class_alias(CustomListAssignedTargetingOptionDetails::class, 'Google_Service_DisplayVideo_CustomListAssignedTargetingOptionDetails');
