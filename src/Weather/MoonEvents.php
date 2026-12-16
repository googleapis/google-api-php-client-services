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

namespace Google\Service\Weather;

class MoonEvents extends \Google\Collection
{
  /**
   * Unspecified moon phase.
   */
  public const MOON_PHASE_PHASE_UNSPECIFIED = 'PHASE_UNSPECIFIED';
  /**
   * The moon is not illuminated by the sun.
   */
  public const MOON_PHASE_NEW_MOON = 'NEW_MOON';
  /**
   * The moon is lit by 0%-50% on its right side in the northern hemisphere 🌒
   * and on its left side in the southern hemisphere 🌘.
   */
  public const MOON_PHASE_WAXING_CRESCENT = 'WAXING_CRESCENT';
  /**
   * The moon is lit by 50.1% on its right side in the northern hemisphere 🌓 and
   * on its left side in the southern hemisphere 🌗.
   */
  public const MOON_PHASE_FIRST_QUARTER = 'FIRST_QUARTER';
  /**
   * The moon is lit by 50%-100% on its right side in the northern hemisphere 🌔
   * and on its left side in the southern hemisphere 🌖.
   */
  public const MOON_PHASE_WAXING_GIBBOUS = 'WAXING_GIBBOUS';
  /**
   * The moon is fully illuminated.
   */
  public const MOON_PHASE_FULL_MOON = 'FULL_MOON';
  /**
   * The moon is lit by 50%-100% on its left side in the northern hemisphere 🌖
   * and on its right side in the southern hemisphere 🌔.
   */
  public const MOON_PHASE_WANING_GIBBOUS = 'WANING_GIBBOUS';
  /**
   * The moon is lit by 50.1% on its left side in the northern hemisphere 🌗 and
   * on its right side in the southern hemisphere 🌓.
   */
  public const MOON_PHASE_LAST_QUARTER = 'LAST_QUARTER';
  /**
   * The moon is lit by 0%-50% on its left side in the northern hemisphere 🌘 and
   * on its right side in the southern hemisphere 🌒.
   */
  public const MOON_PHASE_WANING_CRESCENT = 'WANING_CRESCENT';
  protected $collection_key = 'moonsetTimes';
  /**
   * Optional. The moon phase (a.k.a. lunar phase).
   *
   * @var string
   */
  public $moonPhase;
  /**
   * The time when the upper limb of the moon appears above the horizon (see
   * https://en.wikipedia.org/wiki/Moonrise_and_moonset). NOTE: For most cases,
   * there'll be a single moon rise time per day. In other cases, the list might
   * be empty (e.g. when the moon rises after next day midnight). However, in
   * unique cases (e.g. in polar regions), the list may contain more than one
   * value. In these cases, the values are sorted in ascending order.
   *
   * @var string[]
   */
  public $moonriseTimes;
  /**
   * The time when the upper limb of the moon disappears below the horizon (see
   * https://en.wikipedia.org/wiki/Moonrise_and_moonset). NOTE: For most cases,
   * there'll be a single moon set time per day. In other cases, the list might
   * be empty (e.g. when the moon sets after next day midnight). However, in
   * unique cases (e.g. in polar regions), the list may contain more than one
   * value. In these cases, the values are sorted in ascending order.
   *
   * @var string[]
   */
  public $moonsetTimes;

  /**
   * Optional. The moon phase (a.k.a. lunar phase).
   *
   * Accepted values: PHASE_UNSPECIFIED, NEW_MOON, WAXING_CRESCENT,
   * FIRST_QUARTER, WAXING_GIBBOUS, FULL_MOON, WANING_GIBBOUS, LAST_QUARTER,
   * WANING_CRESCENT
   *
   * @param self::MOON_PHASE_* $moonPhase
   */
  public function setMoonPhase($moonPhase)
  {
    $this->moonPhase = $moonPhase;
  }
  /**
   * @return self::MOON_PHASE_*
   */
  public function getMoonPhase()
  {
    return $this->moonPhase;
  }
  /**
   * The time when the upper limb of the moon appears above the horizon (see
   * https://en.wikipedia.org/wiki/Moonrise_and_moonset). NOTE: For most cases,
   * there'll be a single moon rise time per day. In other cases, the list might
   * be empty (e.g. when the moon rises after next day midnight). However, in
   * unique cases (e.g. in polar regions), the list may contain more than one
   * value. In these cases, the values are sorted in ascending order.
   *
   * @param string[] $moonriseTimes
   */
  public function setMoonriseTimes($moonriseTimes)
  {
    $this->moonriseTimes = $moonriseTimes;
  }
  /**
   * @return string[]
   */
  public function getMoonriseTimes()
  {
    return $this->moonriseTimes;
  }
  /**
   * The time when the upper limb of the moon disappears below the horizon (see
   * https://en.wikipedia.org/wiki/Moonrise_and_moonset). NOTE: For most cases,
   * there'll be a single moon set time per day. In other cases, the list might
   * be empty (e.g. when the moon sets after next day midnight). However, in
   * unique cases (e.g. in polar regions), the list may contain more than one
   * value. In these cases, the values are sorted in ascending order.
   *
   * @param string[] $moonsetTimes
   */
  public function setMoonsetTimes($moonsetTimes)
  {
    $this->moonsetTimes = $moonsetTimes;
  }
  /**
   * @return string[]
   */
  public function getMoonsetTimes()
  {
    return $this->moonsetTimes;
  }
}

// Adding a class alias for backwards compatibility with the previous class name.
class_alias(MoonEvents::class, 'Google_Service_Weather_MoonEvents');
