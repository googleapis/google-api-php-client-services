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

class SunEvents extends \Google\Model
{
  /**
   * The time when the sun rises. NOTE: In some unique cases (e.g. north of the
   * artic circle) there may be no sunrise time for a day. In these cases, this
   * field will be unset.
   *
   * @var string
   */
  public $sunriseTime;
  /**
   * The time when the sun sets. NOTE: In some unique cases (e.g. north of the
   * artic circle) there may be no sunset time for a day. In these cases, this
   * field will be unset.
   *
   * @var string
   */
  public $sunsetTime;

  /**
   * The time when the sun rises. NOTE: In some unique cases (e.g. north of the
   * artic circle) there may be no sunrise time for a day. In these cases, this
   * field will be unset.
   *
   * @param string $sunriseTime
   */
  public function setSunriseTime($sunriseTime)
  {
    $this->sunriseTime = $sunriseTime;
  }
  /**
   * @return string
   */
  public function getSunriseTime()
  {
    return $this->sunriseTime;
  }
  /**
   * The time when the sun sets. NOTE: In some unique cases (e.g. north of the
   * artic circle) there may be no sunset time for a day. In these cases, this
   * field will be unset.
   *
   * @param string $sunsetTime
   */
  public function setSunsetTime($sunsetTime)
  {
    $this->sunsetTime = $sunsetTime;
  }
  /**
   * @return string
   */
  public function getSunsetTime()
  {
    return $this->sunsetTime;
  }
}

// Adding a class alias for backwards compatibility with the previous class name.
class_alias(SunEvents::class, 'Google_Service_Weather_SunEvents');
