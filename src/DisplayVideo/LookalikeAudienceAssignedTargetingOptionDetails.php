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

class LookalikeAudienceAssignedTargetingOptionDetails extends \Google\Model
{
  /**
   * Required. Id of the lookalike audience.
   *
   * @var string
   */
  public $lookalikeAudienceId;
  /**
   * Optional. Indicates if this option is being negatively targeted.
   *
   * @var bool
   */
  public $negative;

  /**
   * Required. Id of the lookalike audience.
   *
   * @param string $lookalikeAudienceId
   */
  public function setLookalikeAudienceId($lookalikeAudienceId)
  {
    $this->lookalikeAudienceId = $lookalikeAudienceId;
  }
  /**
   * @return string
   */
  public function getLookalikeAudienceId()
  {
    return $this->lookalikeAudienceId;
  }
  /**
   * Optional. Indicates if this option is being negatively targeted.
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
}

// Adding a class alias for backwards compatibility with the previous class name.
class_alias(LookalikeAudienceAssignedTargetingOptionDetails::class, 'Google_Service_DisplayVideo_LookalikeAudienceAssignedTargetingOptionDetails');
