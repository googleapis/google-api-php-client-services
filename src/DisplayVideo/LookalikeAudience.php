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

class LookalikeAudience extends \Google\Collection
{
  /**
   * Default value when type is not specified or is unknown.
   */
  public const REACH_LEVEL_LOOKALIKE_AUDIENCE_REACH_LEVEL_UNSPECIFIED = 'LOOKALIKE_AUDIENCE_REACH_LEVEL_UNSPECIFIED';
  /**
   * Least reach level.
   */
  public const REACH_LEVEL_LEAST_REACH = 'LEAST_REACH';
  /**
   * Medium reach level.
   */
  public const REACH_LEVEL_MEDIUM_REACH = 'MEDIUM_REACH';
  /**
   * Most reach level.
   */
  public const REACH_LEVEL_MOST_REACH = 'MOST_REACH';
  protected $collection_key = 'seedAudienceListIds';
  /**
   * Required. The display name of the Lookalike audience.
   *
   * @var string
   */
  public $displayName;
  /**
   * Required. 2-letter ISO 3166 region code for the Lookalike audience regions.
   *
   * @var string[]
   */
  public $geographyCodes;
  /**
   * Output only. The unique ID of the Lookalike audience. Assigned by the
   * system.
   *
   * @var string
   */
  public $lookalikeAudienceId;
  /**
   * Output only. The resource name of the lookalike audience.
   *
   * @var string
   */
  public $name;
  /**
   * Required. The reach level of the Lookalike audience.
   *
   * @var string
   */
  public $reachLevel;
  /**
   * Required. The list of seed audience list IDs.
   *
   * @var string[]
   */
  public $seedAudienceListIds;

  /**
   * Required. The display name of the Lookalike audience.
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
   * Required. 2-letter ISO 3166 region code for the Lookalike audience regions.
   *
   * @param string[] $geographyCodes
   */
  public function setGeographyCodes($geographyCodes)
  {
    $this->geographyCodes = $geographyCodes;
  }
  /**
   * @return string[]
   */
  public function getGeographyCodes()
  {
    return $this->geographyCodes;
  }
  /**
   * Output only. The unique ID of the Lookalike audience. Assigned by the
   * system.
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
   * Output only. The resource name of the lookalike audience.
   *
   * @param string $name
   */
  public function setName($name)
  {
    $this->name = $name;
  }
  /**
   * @return string
   */
  public function getName()
  {
    return $this->name;
  }
  /**
   * Required. The reach level of the Lookalike audience.
   *
   * Accepted values: LOOKALIKE_AUDIENCE_REACH_LEVEL_UNSPECIFIED, LEAST_REACH,
   * MEDIUM_REACH, MOST_REACH
   *
   * @param self::REACH_LEVEL_* $reachLevel
   */
  public function setReachLevel($reachLevel)
  {
    $this->reachLevel = $reachLevel;
  }
  /**
   * @return self::REACH_LEVEL_*
   */
  public function getReachLevel()
  {
    return $this->reachLevel;
  }
  /**
   * Required. The list of seed audience list IDs.
   *
   * @param string[] $seedAudienceListIds
   */
  public function setSeedAudienceListIds($seedAudienceListIds)
  {
    $this->seedAudienceListIds = $seedAudienceListIds;
  }
  /**
   * @return string[]
   */
  public function getSeedAudienceListIds()
  {
    return $this->seedAudienceListIds;
  }
}

// Adding a class alias for backwards compatibility with the previous class name.
class_alias(LookalikeAudience::class, 'Google_Service_DisplayVideo_LookalikeAudience');
