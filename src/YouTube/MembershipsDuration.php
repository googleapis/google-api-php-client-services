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

class MembershipsDuration extends \Google\Model
{
  /**
   * The date and time when the member's continuous active membership started
   * across all levels, formatted in UTC ISO 8601 (`YYYY-MM-
   * DDThh:mm:ss.ssssssZ`). Different periods of that continuous membership
   * might have been spent at different levels.
   *
   * @var string
   */
  public $memberSince;
  /**
   * The cumulative number of complete months (rounded down to the nearest
   * integer) that the user has been a member across all levels. This total
   * doesn't imply that the membership was continuous for that entire duration.
   *
   * @var int
   */
  public $memberTotalDurationMonths;

  /**
   * The date and time when the member's continuous active membership started
   * across all levels, formatted in UTC ISO 8601 (`YYYY-MM-
   * DDThh:mm:ss.ssssssZ`). Different periods of that continuous membership
   * might have been spent at different levels.
   *
   * @param string $memberSince
   */
  public function setMemberSince($memberSince)
  {
    $this->memberSince = $memberSince;
  }
  /**
   * @return string
   */
  public function getMemberSince()
  {
    return $this->memberSince;
  }
  /**
   * The cumulative number of complete months (rounded down to the nearest
   * integer) that the user has been a member across all levels. This total
   * doesn't imply that the membership was continuous for that entire duration.
   *
   * @param int $memberTotalDurationMonths
   */
  public function setMemberTotalDurationMonths($memberTotalDurationMonths)
  {
    $this->memberTotalDurationMonths = $memberTotalDurationMonths;
  }
  /**
   * @return int
   */
  public function getMemberTotalDurationMonths()
  {
    return $this->memberTotalDurationMonths;
  }
}

// Adding a class alias for backwards compatibility with the previous class name.
class_alias(MembershipsDuration::class, 'Google_Service_YouTube_MembershipsDuration');
