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

class QuantitativePrecipitationForecast extends \Google\Model
{
  /**
   * Unspecified precipitation unit.
   */
  public const UNIT_UNIT_UNSPECIFIED = 'UNIT_UNSPECIFIED';
  /**
   * The amount of precipitation is measured in millimeters.
   */
  public const UNIT_MILLIMETERS = 'MILLIMETERS';
  /**
   * The amount of precipitation is measured in inches.
   */
  public const UNIT_INCHES = 'INCHES';
  /**
   * The amount of precipitation, measured as liquid water equivalent, that has
   * accumulated over a period of time.
   *
   * @var float
   */
  public $quantity;
  /**
   * The code of the unit used to measure the amount of accumulated
   * precipitation.
   *
   * @var string
   */
  public $unit;

  /**
   * The amount of precipitation, measured as liquid water equivalent, that has
   * accumulated over a period of time.
   *
   * @param float $quantity
   */
  public function setQuantity($quantity)
  {
    $this->quantity = $quantity;
  }
  /**
   * @return float
   */
  public function getQuantity()
  {
    return $this->quantity;
  }
  /**
   * The code of the unit used to measure the amount of accumulated
   * precipitation.
   *
   * Accepted values: UNIT_UNSPECIFIED, MILLIMETERS, INCHES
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
class_alias(QuantitativePrecipitationForecast::class, 'Google_Service_Weather_QuantitativePrecipitationForecast');
