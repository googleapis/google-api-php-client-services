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

class ForecastDayPart extends \Google\Model
{
  /**
   * Average cloud cover percent. **Note:** This field is omitted from the
   * response for locations in Japan and South Korea.
   *
   * @var int
   */
  public $cloudCover;
  protected $iceThicknessType = IceThickness::class;
  protected $iceThicknessDataType = '';
  protected $intervalType = Interval::class;
  protected $intervalDataType = '';
  protected $precipitationType = Precipitation::class;
  protected $precipitationDataType = '';
  /**
   * The forecasted percent of relative humidity (values from 0 to 100).
   *
   * @var int
   */
  public $relativeHumidity;
  /**
   * The average thunderstorm probability. **Note:** This field is omitted from
   * the response for locations in Japan and South Korea.
   *
   * @var int
   */
  public $thunderstormProbability;
  /**
   * The maximum forecasted ultraviolet (UV) index.
   *
   * @var int
   */
  public $uvIndex;
  protected $weatherConditionType = WeatherCondition::class;
  protected $weatherConditionDataType = '';
  protected $windType = Wind::class;
  protected $windDataType = '';

  /**
   * Average cloud cover percent. **Note:** This field is omitted from the
   * response for locations in Japan and South Korea.
   *
   * @param int $cloudCover
   */
  public function setCloudCover($cloudCover)
  {
    $this->cloudCover = $cloudCover;
  }
  /**
   * @return int
   */
  public function getCloudCover()
  {
    return $this->cloudCover;
  }
  /**
   * The accumulated amount of ice for the part of the day.
   *
   * @param IceThickness $iceThickness
   */
  public function setIceThickness(IceThickness $iceThickness)
  {
    $this->iceThickness = $iceThickness;
  }
  /**
   * @return IceThickness
   */
  public function getIceThickness()
  {
    return $this->iceThickness;
  }
  /**
   * The UTC date and time when this part of the day starts (inclusive) and ends
   * (exclusive). A daytime part starts at 7am and ends at 7pm the same day,
   * local time, and a nighttime part starts at 7pm and ends at 7am the next
   * day, local time. For example: If the local time zone is UTC-7, then the
   * daytime interval will start at the time `14:00:00.000Z` and end at
   * `02:00:00.000Z` the next day and the nighttime interval will start at
   * `02:00:00.000Z` the next day and end at `14:00:00.000Z` that same day.
   * **Note:** When returned within `full_day_forecast` (for locations in Japan
   * and South Korea), `interval` starts at 12am (midnight) and ends at 12am the
   * next day, local time.
   *
   * @param Interval $interval
   */
  public function setInterval(Interval $interval)
  {
    $this->interval = $interval;
  }
  /**
   * @return Interval
   */
  public function getInterval()
  {
    return $this->interval;
  }
  /**
   * The forecasted precipitation.
   *
   * @param Precipitation $precipitation
   */
  public function setPrecipitation(Precipitation $precipitation)
  {
    $this->precipitation = $precipitation;
  }
  /**
   * @return Precipitation
   */
  public function getPrecipitation()
  {
    return $this->precipitation;
  }
  /**
   * The forecasted percent of relative humidity (values from 0 to 100).
   *
   * @param int $relativeHumidity
   */
  public function setRelativeHumidity($relativeHumidity)
  {
    $this->relativeHumidity = $relativeHumidity;
  }
  /**
   * @return int
   */
  public function getRelativeHumidity()
  {
    return $this->relativeHumidity;
  }
  /**
   * The average thunderstorm probability. **Note:** This field is omitted from
   * the response for locations in Japan and South Korea.
   *
   * @param int $thunderstormProbability
   */
  public function setThunderstormProbability($thunderstormProbability)
  {
    $this->thunderstormProbability = $thunderstormProbability;
  }
  /**
   * @return int
   */
  public function getThunderstormProbability()
  {
    return $this->thunderstormProbability;
  }
  /**
   * The maximum forecasted ultraviolet (UV) index.
   *
   * @param int $uvIndex
   */
  public function setUvIndex($uvIndex)
  {
    $this->uvIndex = $uvIndex;
  }
  /**
   * @return int
   */
  public function getUvIndex()
  {
    return $this->uvIndex;
  }
  /**
   * The forecasted weather condition.
   *
   * @param WeatherCondition $weatherCondition
   */
  public function setWeatherCondition(WeatherCondition $weatherCondition)
  {
    $this->weatherCondition = $weatherCondition;
  }
  /**
   * @return WeatherCondition
   */
  public function getWeatherCondition()
  {
    return $this->weatherCondition;
  }
  /**
   * The average wind direction and maximum speed and gust.
   *
   * @param Wind $wind
   */
  public function setWind(Wind $wind)
  {
    $this->wind = $wind;
  }
  /**
   * @return Wind
   */
  public function getWind()
  {
    return $this->wind;
  }
}

// Adding a class alias for backwards compatibility with the previous class name.
class_alias(ForecastDayPart::class, 'Google_Service_Weather_ForecastDayPart');
