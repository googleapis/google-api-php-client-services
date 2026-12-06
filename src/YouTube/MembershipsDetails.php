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

class MembershipsDetails extends \Google\Collection
{
  protected $collection_key = 'membershipsDurationAtLevels';
  /**
   * IDs of all membership levels that the member can access, including the
   * active level and all lower levels included through that membership.
   *
   * @var string[]
   */
  public $accessibleLevels;
  /**
   * The ID of the highest membership level that the member channel can access.
   * Corresponds to the [`id`](https://developers.google.com/youtube/data/refere
   * nce/rest/v3/membershipsLevels#MembershipsLevel.FIELDS.id) property of a
   * `membershipsLevel` resource.
   *
   * @var string
   */
  public $highestAccessibleLevel;
  /**
   * The display name of the highest membership level that the member channel
   * can access. Corresponds to the `snippet.levelDetails.displayName` property
   * of a [`membershipsLevel`](https://developers.google.com/youtube/data/refere
   * nce/rest/v3/membershipsLevels) resource. Omitted if the level isn't
   * publicly available (for example, if it was rejected or removed).
   *
   * @var string
   */
  public $highestAccessibleLevelDisplayName;
  protected $membershipsDurationType = MembershipsDuration::class;
  protected $membershipsDurationDataType = '';
  protected $membershipsDurationAtLevelsType = MembershipsDurationAtLevel::class;
  protected $membershipsDurationAtLevelsDataType = 'array';

  /**
   * IDs of all membership levels that the member can access, including the
   * active level and all lower levels included through that membership.
   *
   * @param string[] $accessibleLevels
   */
  public function setAccessibleLevels($accessibleLevels)
  {
    $this->accessibleLevels = $accessibleLevels;
  }
  /**
   * @return string[]
   */
  public function getAccessibleLevels()
  {
    return $this->accessibleLevels;
  }
  /**
   * The ID of the highest membership level that the member channel can access.
   * Corresponds to the [`id`](https://developers.google.com/youtube/data/refere
   * nce/rest/v3/membershipsLevels#MembershipsLevel.FIELDS.id) property of a
   * `membershipsLevel` resource.
   *
   * @param string $highestAccessibleLevel
   */
  public function setHighestAccessibleLevel($highestAccessibleLevel)
  {
    $this->highestAccessibleLevel = $highestAccessibleLevel;
  }
  /**
   * @return string
   */
  public function getHighestAccessibleLevel()
  {
    return $this->highestAccessibleLevel;
  }
  /**
   * The display name of the highest membership level that the member channel
   * can access. Corresponds to the `snippet.levelDetails.displayName` property
   * of a [`membershipsLevel`](https://developers.google.com/youtube/data/refere
   * nce/rest/v3/membershipsLevels) resource. Omitted if the level isn't
   * publicly available (for example, if it was rejected or removed).
   *
   * @param string $highestAccessibleLevelDisplayName
   */
  public function setHighestAccessibleLevelDisplayName($highestAccessibleLevelDisplayName)
  {
    $this->highestAccessibleLevelDisplayName = $highestAccessibleLevelDisplayName;
  }
  /**
   * @return string
   */
  public function getHighestAccessibleLevelDisplayName()
  {
    return $this->highestAccessibleLevelDisplayName;
  }
  /**
   * Information about the overall duration of the member's membership without
   * regard to pricing levels. The `membershipsDurationAtLevels` array contains
   * duration details for each individual level the member can access. For
   * example, suppose a member joins at level 1 in January through March, has no
   * membership in April and May, restarts at level 1 in June, and upgrades to
   * level 2 in August. An API call in October returns: ```json
   * "membershipsDetails": { "membershipsDuration": { "memberSince":
   * "2020-06-01T12:00:00.000000Z", "memberTotalDurationMonths": 7 },
   * "membershipsDurationAtLevels": [ { "level": "level_1_ID", "memberSince":
   * "2020-06-01T12:00:00.000000Z", "memberTotalDurationMonths": 7 }, { "level":
   * "level_2_ID", "memberSince": "2020-08-01T12:00:00.000000Z",
   * "memberTotalDurationMonths": 2 } ] } ```
   *
   * @param MembershipsDuration $membershipsDuration
   */
  public function setMembershipsDuration(MembershipsDuration $membershipsDuration)
  {
    $this->membershipsDuration = $membershipsDuration;
  }
  /**
   * @return MembershipsDuration
   */
  public function getMembershipsDuration()
  {
    return $this->membershipsDuration;
  }
  /**
   * Duration details for each membership level that the member can access. Each
   * item covers a level included in `accessibleLevels` for which a duration
   * summary is available.
   *
   * @param MembershipsDurationAtLevel[] $membershipsDurationAtLevels
   */
  public function setMembershipsDurationAtLevels($membershipsDurationAtLevels)
  {
    $this->membershipsDurationAtLevels = $membershipsDurationAtLevels;
  }
  /**
   * @return MembershipsDurationAtLevel[]
   */
  public function getMembershipsDurationAtLevels()
  {
    return $this->membershipsDurationAtLevels;
  }
}

// Adding a class alias for backwards compatibility with the previous class name.
class_alias(MembershipsDetails::class, 'Google_Service_YouTube_MembershipsDetails');
