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

class PrecipitationProbability extends \Google\Model
{
  /**
   * Unspecified precipitation type.
   */
  public const TYPE_TYPE_UNSPECIFIED = 'TYPE_UNSPECIFIED';
  /**
   * No precipitation.
   */
  public const TYPE_NONE = 'NONE';
  /**
   * Snow precipitation.
   */
  public const TYPE_SNOW = 'SNOW';
  /**
   * Rain precipitation.
   */
  public const TYPE_RAIN = 'RAIN';
  /**
   * Light rain precipitation.
   */
  public const TYPE_LIGHT_RAIN = 'LIGHT_RAIN';
  /**
   * Heavy rain precipitation.
   */
  public const TYPE_HEAVY_RAIN = 'HEAVY_RAIN';
  /**
   * Both rain and snow precipitations.
   */
  public const TYPE_RAIN_AND_SNOW = 'RAIN_AND_SNOW';
  /**
   * Sleet precipitation.
   */
  public const TYPE_SLEET = 'SLEET';
  /**
   * Freezing rain precipitation.
   */
  public const TYPE_FREEZING_RAIN = 'FREEZING_RAIN';
  /**
   * Hail precipitation.
   */
  public const TYPE_PRECIPITATION_TYPE_HAIL = 'PRECIPITATION_TYPE_HAIL';
  /**
   * A percentage from 0 to 100 that indicates the chances of precipitation.
   *
   * @var int
   */
  public $percent;
  /**
   * Optional. A code that indicates the type of precipitation.
   *
   * @var string
   */
  public $type;

  /**
   * A percentage from 0 to 100 that indicates the chances of precipitation.
   *
   * @param int $percent
   */
  public function setPercent($percent)
  {
    $this->percent = $percent;
  }
  /**
   * @return int
   */
  public function getPercent()
  {
    return $this->percent;
  }
  /**
   * Optional. A code that indicates the type of precipitation.
   *
   * Accepted values: TYPE_UNSPECIFIED, NONE, SNOW, RAIN, LIGHT_RAIN,
   * HEAVY_RAIN, RAIN_AND_SNOW, SLEET, FREEZING_RAIN, PRECIPITATION_TYPE_HAIL
   *
   * @param self::TYPE_* $type
   */
  public function setType($type)
  {
    $this->type = $type;
  }
  /**
   * @return self::TYPE_*
   */
  public function getType()
  {
    return $this->type;
  }
}

// Adding a class alias for backwards compatibility with the previous class name.
class_alias(PrecipitationProbability::class, 'Google_Service_Weather_PrecipitationProbability');
