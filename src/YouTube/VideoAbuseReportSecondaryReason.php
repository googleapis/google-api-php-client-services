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

namespace Google\Service\YouTube;

class VideoAbuseReportSecondaryReason extends \Google\Model
{
  /**
   * The ID that YouTube uses to identify the secondary reason. When calling the
   * [`videos.reportAbuse`](https://developers.google.com/youtube/data/reference
   * /rest/v3/videos/reportAbuse) method, use this value to set the
   * `secondaryReasonId` property.
   *
   * @var string
   */
  public $id;
  /**
   * The localized label for this abuse report secondary reason.
   *
   * @var string
   */
  public $label;

  /**
   * The ID that YouTube uses to identify the secondary reason. When calling the
   * [`videos.reportAbuse`](https://developers.google.com/youtube/data/reference
   * /rest/v3/videos/reportAbuse) method, use this value to set the
   * `secondaryReasonId` property.
   *
   * @param string $id
   */
  public function setId($id)
  {
    $this->id = $id;
  }
  /**
   * @return string
   */
  public function getId()
  {
    return $this->id;
  }
  /**
   * The localized label for this abuse report secondary reason.
   *
   * @param string $label
   */
  public function setLabel($label)
  {
    $this->label = $label;
  }
  /**
   * @return string
   */
  public function getLabel()
  {
    return $this->label;
  }
}

// Adding a class alias for backwards compatibility with the previous class name.
class_alias(VideoAbuseReportSecondaryReason::class, 'Google_Service_YouTube_VideoAbuseReportSecondaryReason');
