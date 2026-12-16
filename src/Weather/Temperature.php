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

class Temperature extends \Google\Model
{
  /**
   * The temperature unit is unspecified.
   */
  public const UNIT_UNIT_UNSPECIFIED = 'UNIT_UNSPECIFIED';
  /**
   * The temperature is measured in Celsius.
   */
  public const UNIT_CELSIUS = 'CELSIUS';
  /**
   * The temperature is measured in Fahrenheit.
   */
  public const UNIT_FAHRENHEIT = 'FAHRENHEIT';
  /**
   * The temperature value (in degrees) in the specified unit.
   *
   * @var float
   */
  public $degrees;
  /**
   * Optional. The code for the unit used to measure the temperature value.
   *
   * @var string
   */
  public $unit;

  /**
   * The temperature value (in degrees) in the specified unit.
   *
   * @param float $degrees
   */
  public function setDegrees($degrees)
  {
    $this->degrees = $degrees;
  }
  /**
   * @return float
   */
  public function getDegrees()
  {
    return $this->degrees;
  }
  /**
   * Optional. The code for the unit used to measure the temperature value.
   *
   * Accepted values: UNIT_UNSPECIFIED, CELSIUS, FAHRENHEIT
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
}

// Adding a class alias for backwards compatibility with the previous class name.
class_alias(Temperature::class, 'Google_Service_Weather_Temperature');
