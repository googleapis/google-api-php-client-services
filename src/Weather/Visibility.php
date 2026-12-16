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

class Visibility extends \Google\Model
{
  /**
   * The visibility unit is unspecified.
   */
  public const UNIT_UNIT_UNSPECIFIED = 'UNIT_UNSPECIFIED';
  /**
   * The visibility is measured in kilometers.
   */
  public const UNIT_KILOMETERS = 'KILOMETERS';
  /**
   * The visibility is measured in miles.
   */
  public const UNIT_MILES = 'MILES';
  /**
   * The visibility distance in the specified unit.
   *
   * @var float
   */
  public $distance;
  /**
   * The code that represents the unit used to measure the distance.
   *
   * @var string
   */
  public $unit;

  /**
   * The visibility distance in the specified unit.
   *
   * @param float $distance
   */
  public function setDistance($distance)
  {
    $this->distance = $distance;
  }
  /**
   * @return float
   */
  public function getDistance()
  {
    return $this->distance;
  }
  /**
   * The code that represents the unit used to measure the distance.
   *
   * Accepted values: UNIT_UNSPECIFIED, KILOMETERS, MILES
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
class_alias(Visibility::class, 'Google_Service_Weather_Visibility');
