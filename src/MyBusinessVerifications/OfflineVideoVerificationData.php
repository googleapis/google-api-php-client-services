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

namespace Google\Service\MyBusinessVerifications;

class OfflineVideoVerificationData extends \Google\Model
{
  /**
   * Output only. Actionable URL directing the user to the first-party video
   * capture flow.
   *
   * @var string
   */
  public $videoCaptureUrl;

  /**
   * Output only. Actionable URL directing the user to the first-party video
   * capture flow.
   *
   * @param string $videoCaptureUrl
   */
  public function setVideoCaptureUrl($videoCaptureUrl)
  {
    $this->videoCaptureUrl = $videoCaptureUrl;
  }
  /**
   * @return string
   */
  public function getVideoCaptureUrl()
  {
    return $this->videoCaptureUrl;
  }
}

// Adding a class alias for backwards compatibility with the previous class name.
class_alias(OfflineVideoVerificationData::class, 'Google_Service_MyBusinessVerifications_OfflineVideoVerificationData');
