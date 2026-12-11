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

namespace Google\Service\ThreatIntelligenceService;

class ProfileMatch extends \Google\Model
{
  /**
   * Verbatim threat text that matched profile_entry.
   *
   * @var string
   */
  public $postIndicator;
  /**
   * Matched organization profile entry.
   *
   * @var string
   */
  public $profileEntry;

  /**
   * Verbatim threat text that matched profile_entry.
   *
   * @param string $postIndicator
   */
  public function setPostIndicator($postIndicator)
  {
    $this->postIndicator = $postIndicator;
  }
  /**
   * @return string
   */
  public function getPostIndicator()
  {
    return $this->postIndicator;
  }
  /**
   * Matched organization profile entry.
   *
   * @param string $profileEntry
   */
  public function setProfileEntry($profileEntry)
  {
    $this->profileEntry = $profileEntry;
  }
  /**
   * @return string
   */
  public function getProfileEntry()
  {
    return $this->profileEntry;
  }
}

// Adding a class alias for backwards compatibility with the previous class name.
class_alias(ProfileMatch::class, 'Google_Service_ThreatIntelligenceService_ProfileMatch');
