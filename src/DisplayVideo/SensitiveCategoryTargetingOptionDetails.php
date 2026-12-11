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

class SensitiveCategoryTargetingOptionDetails extends \Google\Model
{
  /**
   * Serves as a placeholder and doesn't specify a Display & Video 360 sensitive
   * category.
   */
  public const SENSITIVE_CATEGORY_SENSITIVE_CATEGORY_UNSPECIFIED = 'SENSITIVE_CATEGORY_UNSPECIFIED';
  /**
   * YouTube videos embedded on websites outside of YouTube.com.
   */
  public const SENSITIVE_CATEGORY_SENSITIVE_CATEGORY_EMBEDDED_VIDEO = 'SENSITIVE_CATEGORY_EMBEDDED_VIDEO';
  /**
   * Video of live events streamed over the internet.
   */
  public const SENSITIVE_CATEGORY_SENSITIVE_CATEGORY_LIVE_STREAMING_VIDEO = 'SENSITIVE_CATEGORY_LIVE_STREAMING_VIDEO';
  /**
   * Output only. An enum for the Display & Video 360 Sensitive category content
   * classifier.
   *
   * @var string
   */
  public $sensitiveCategory;

  /**
   * Output only. An enum for the Display & Video 360 Sensitive category content
   * classifier.
   *
   * Accepted values: SENSITIVE_CATEGORY_UNSPECIFIED,
   * SENSITIVE_CATEGORY_EMBEDDED_VIDEO, SENSITIVE_CATEGORY_LIVE_STREAMING_VIDEO
   *
   * @param self::SENSITIVE_CATEGORY_* $sensitiveCategory
   */
  public function setSensitiveCategory($sensitiveCategory)
  {
    $this->sensitiveCategory = $sensitiveCategory;
  }
  /**
   * @return self::SENSITIVE_CATEGORY_*
   */
  public function getSensitiveCategory()
  {
    return $this->sensitiveCategory;
  }
}

// Adding a class alias for backwards compatibility with the previous class name.
class_alias(SensitiveCategoryTargetingOptionDetails::class, 'Google_Service_DisplayVideo_SensitiveCategoryTargetingOptionDetails');
