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

class WindSpeed extends \Google\Model
{
  /**
   * The speed unit is unspecified.
   */
  public const UNIT_UNIT_UNSPECIFIED = 'UNIT_UNSPECIFIED';
  /**
   * The speed is measured in kilometers per hour.
   */
  public const UNIT_KILOMETERS_PER_HOUR = 'KILOMETERS_PER_HOUR';
  /**
   * The speed is measured in miles per hour.
   */
  public const UNIT_MILES_PER_HOUR = 'MILES_PER_HOUR';
  /**
   * Optional. The code that represents the unit used to measure the wind speed.
   *
   * @var string
   */
  public $unit;
  /**
   * The value of the wind speed.
   *
   * @var float
   */
  public $value;

  /**
   * Optional. The code that represents the unit used to measure the wind speed.
   *
   * Accepted values: UNIT_UNSPECIFIED, KILOMETERS_PER_HOUR, MILES_PER_HOUR
   *
   * @param self::UNIT_* $unit
   */
  public function setUnit($unit)
  {
    $this->unit = $unit;
  }
  /**
   * @return self::UNIT_*
   */
  public function getUnit()
  {
    return $this->unit;
  }
  /**
   * The value of the wind speed.
   *
   * @param float $value
   */
  public function setValue($value)
  {
    $this->value = $value;
  }
  /**
   * @return float
   */
  public function getValue()
  {
    return $this->value;
  }
}

// Adding a class alias for backwards compatibility with the previous class name.
class_alias(WindSpeed::class, 'Google_Service_Weather_WindSpeed');
