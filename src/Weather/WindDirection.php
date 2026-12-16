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

class WindDirection extends \Google\Model
{
  /**
   * The cardinal direction is unspecified.
   */
  public const CARDINAL_CARDINAL_UNSPECIFIED = 'CARDINAL_UNSPECIFIED';
  /**
   * The north cardinal direction.
   */
  public const CARDINAL_NORTH = 'NORTH';
  /**
   * The north-northeast secondary intercardinal direction.
   */
  public const CARDINAL_NORTH_NORTHEAST = 'NORTH_NORTHEAST';
  /**
   * The northeast intercardinal direction.
   */
  public const CARDINAL_NORTHEAST = 'NORTHEAST';
  /**
   * The east-northeast secondary intercardinal direction.
   */
  public const CARDINAL_EAST_NORTHEAST = 'EAST_NORTHEAST';
  /**
   * The east cardinal direction.
   */
  public const CARDINAL_EAST = 'EAST';
  /**
   * The east-southeast secondary intercardinal direction.
   */
  public const CARDINAL_EAST_SOUTHEAST = 'EAST_SOUTHEAST';
  /**
   * The southeast intercardinal direction.
   */
  public const CARDINAL_SOUTHEAST = 'SOUTHEAST';
  /**
   * The south-southeast secondary intercardinal direction.
   */
  public const CARDINAL_SOUTH_SOUTHEAST = 'SOUTH_SOUTHEAST';
  /**
   * The south cardinal direction.
   */
  public const CARDINAL_SOUTH = 'SOUTH';
  /**
   * The south-southwest secondary intercardinal direction.
   */
  public const CARDINAL_SOUTH_SOUTHWEST = 'SOUTH_SOUTHWEST';
  /**
   * The southwest intercardinal direction.
   */
  public const CARDINAL_SOUTHWEST = 'SOUTHWEST';
  /**
   * The west-southwest secondary intercardinal direction.
   */
  public const CARDINAL_WEST_SOUTHWEST = 'WEST_SOUTHWEST';
  /**
   * The west cardinal direction.
   */
  public const CARDINAL_WEST = 'WEST';
  /**
   * The west-northwest secondary intercardinal direction.
   */
  public const CARDINAL_WEST_NORTHWEST = 'WEST_NORTHWEST';
  /**
   * The northwest intercardinal direction.
   */
  public const CARDINAL_NORTHWEST = 'NORTHWEST';
  /**
   * The north-northwest secondary intercardinal direction.
   */
  public const CARDINAL_NORTH_NORTHWEST = 'NORTH_NORTHWEST';
  /**
   * Optional. The code that represents the cardinal direction from which the
   * wind is blowing.
   *
   * @var string
   */
  public $cardinal;
  /**
   * The direction of the wind in degrees (values from 0 to 360).
   *
   * @var int
   */
  public $degrees;

  /**
   * Optional. The code that represents the cardinal direction from which the
   * wind is blowing.
   *
   * Accepted values: CARDINAL_UNSPECIFIED, NORTH, NORTH_NORTHEAST, NORTHEAST,
   * EAST_NORTHEAST, EAST, EAST_SOUTHEAST, SOUTHEAST, SOUTH_SOUTHEAST, SOUTH,
   * SOUTH_SOUTHWEST, SOUTHWEST, WEST_SOUTHWEST, WEST, WEST_NORTHWEST,
   * NORTHWEST, NORTH_NORTHWEST
   *
   * @param self::CARDINAL_* $cardinal
   */
  public function setCardinal($cardinal)
  {
    $this->cardinal = $cardinal;
  }
  /**
   * @return self::CARDINAL_*
   */
  public function getCardinal()
  {
    return $this->cardinal;
  }
  /**
   * The direction of the wind in degrees (values from 0 to 360).
   *
   * @param int $degrees
   */
  public function setDegrees($degrees)
  {
    $this->degrees = $degrees;
  }
  /**
   * @return int
   */
  public function getDegrees()
  {
    return $this->degrees;
  }
}

// Adding a class alias for backwards compatibility with the previous class name.
class_alias(WindDirection::class, 'Google_Service_Weather_WindDirection');
