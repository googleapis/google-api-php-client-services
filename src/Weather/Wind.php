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

class Wind extends \Google\Model
{
  protected $directionType = WindDirection::class;
  protected $directionDataType = '';
  protected $gustType = WindSpeed::class;
  protected $gustDataType = '';
  protected $speedType = WindSpeed::class;
  protected $speedDataType = '';

  /**
   * The direction of the wind, the angle it is coming from.
   *
   * @param WindDirection $direction
   */
  public function setDirection(WindDirection $direction)
  {
    $this->direction = $direction;
  }
  /**
   * @return WindDirection
   */
  public function getDirection()
  {
    return $this->direction;
  }
  /**
   * The wind gust (sudden increase in the wind speed). **Note:** Wind gust is
   * not supported for locations in Japan and South Korea across the
   * `currentConditions`, `forecast.hours`, and `forecast.days` endpoints. It is
   * omitted from the `Wind` object.
   *
   * @param WindSpeed $gust
   */
  public function setGust(WindSpeed $gust)
  {
    $this->gust = $gust;
  }
  /**
   * @return WindSpeed
   */
  public function getGust()
  {
    return $this->gust;
  }
  /**
   * The speed of the wind.
   *
   * @param WindSpeed $speed
   */
  public function setSpeed(WindSpeed $speed)
  {
    $this->speed = $speed;
  }
  /**
   * @return WindSpeed
   */
  public function getSpeed()
  {
    return $this->speed;
  }
}

// Adding a class alias for backwards compatibility with the previous class name.
class_alias(Wind::class, 'Google_Service_Weather_Wind');
