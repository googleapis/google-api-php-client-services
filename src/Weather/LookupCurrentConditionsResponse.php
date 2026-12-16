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

class LookupCurrentConditionsResponse extends \Google\Model
{
  protected $airPressureType = AirPressure::class;
  protected $airPressureDataType = '';
  /**
   * The current percentage of the sky covered by clouds (values from 0 to 100).
   * **Note:** This field is omitted from the response for locations in Japan
   * and South Korea.
   *
   * @var int
   */
  public $cloudCover;
  protected $currentConditionsHistoryType = CurrentConditionsHistory::class;
  protected $currentConditionsHistoryDataType = '';
  /**
   * Current time (UTC) associated with the returned data.
   *
   * @var string
   */
  public $currentTime;
  protected $dewPointType = Temperature::class;
  protected $dewPointDataType = '';
  protected $feelsLikeTemperatureType = Temperature::class;
  protected $feelsLikeTemperatureDataType = '';
  protected $heatIndexType = Temperature::class;
  protected $heatIndexDataType = '';
  /**
   * True if the current time at the requested location is between the local
   * sunrise (inclusive) and the sunset (exclusive) times. Otherwise, it is
   * nighttime (between the sunset and the next sunrise).
   *
   * @var bool
   */
  public $isDaytime;
  protected $precipitationType = Precipitation::class;
  protected $precipitationDataType = '';
  /**
   * The current percent of relative humidity (values from 0 to 100).
   *
   * @var int
   */
  public $relativeHumidity;
  protected $temperatureType = Temperature::class;
  protected $temperatureDataType = '';
  /**
   * The current thunderstorm probability (values from 0 to 100). **Note:** This
   * field is omitted from the response for locations in Japan and South Korea.
   *
   * @var int
   */
  public $thunderstormProbability;
  protected $timeZoneType = TimeZone::class;
  protected $timeZoneDataType = '';
  /**
   * The current ultraviolet (UV) index.
   *
   * @var int
   */
  public $uvIndex;
  protected $visibilityType = Visibility::class;
  protected $visibilityDataType = '';
  protected $weatherConditionType = WeatherCondition::class;
  protected $weatherConditionDataType = '';
  protected $windType = Wind::class;
  protected $windDataType = '';
  protected $windChillType = Temperature::class;
  protected $windChillDataType = '';

  /**
   * The current air pressure conditions.
   *
   * @param AirPressure $airPressure
   */
  public function setAirPressure(AirPressure $airPressure)
  {
    $this->airPressure = $airPressure;
  }
  /**
   * @return AirPressure
   */
  public function getAirPressure()
  {
    return $this->airPressure;
  }
  /**
   * The current percentage of the sky covered by clouds (values from 0 to 100).
   * **Note:** This field is omitted from the response for locations in Japan
   * and South Korea.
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
   * The changes in the current conditions over the last 24 hours.
   *
   * @param CurrentConditionsHistory $currentConditionsHistory
   */
  public function setCurrentConditionsHistory(CurrentConditionsHistory $currentConditionsHistory)
  {
    $this->currentConditionsHistory = $currentConditionsHistory;
  }
  /**
   * @return CurrentConditionsHistory
   */
  public function getCurrentConditionsHistory()
  {
    return $this->currentConditionsHistory;
  }
  /**
   * Current time (UTC) associated with the returned data.
   *
   * @param string $currentTime
   */
  public function setCurrentTime($currentTime)
  {
    $this->currentTime = $currentTime;
  }
  /**
   * @return string
   */
  public function getCurrentTime()
  {
    return $this->currentTime;
  }
  /**
   * The current dew point temperature.
   *
   * @param Temperature $dewPoint
   */
  public function setDewPoint(Temperature $dewPoint)
  {
    $this->dewPoint = $dewPoint;
  }
  /**
   * @return Temperature
   */
  public function getDewPoint()
  {
    return $this->dewPoint;
  }
  /**
   * The measure of how the temperature currently feels like at the requested
   * location.
   *
   * @param Temperature $feelsLikeTemperature
   */
  public function setFeelsLikeTemperature(Temperature $feelsLikeTemperature)
  {
    $this->feelsLikeTemperature = $feelsLikeTemperature;
  }
  /**
   * @return Temperature
   */
  public function getFeelsLikeTemperature()
  {
    return $this->feelsLikeTemperature;
  }
  /**
   * The current heat index temperature. **Note:** For locations in Japan and
   * South Korea, `heatIndex` is returned for high temperatures and omitted
   * otherwise.
   *
   * @param Temperature $heatIndex
   */
  public function setHeatIndex(Temperature $heatIndex)
  {
    $this->heatIndex = $heatIndex;
  }
  /**
   * @return Temperature
   */
  public function getHeatIndex()
  {
    return $this->heatIndex;
  }
  /**
   * True if the current time at the requested location is between the local
   * sunrise (inclusive) and the sunset (exclusive) times. Otherwise, it is
   * nighttime (between the sunset and the next sunrise).
   *
   * @param bool $isDaytime
   */
  public function setIsDaytime($isDaytime)
  {
    $this->isDaytime = $isDaytime;
  }
  /**
   * @return bool
   */
  public function getIsDaytime()
  {
    return $this->isDaytime;
  }
  /**
   * The current precipitation probability and amount of precipitation
   * accumulated over the last hour.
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
   * The current percent of relative humidity (values from 0 to 100).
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
   * The current temperature.
   *
   * @param Temperature $temperature
   */
  public function setTemperature(Temperature $temperature)
  {
    $this->temperature = $temperature;
  }
  /**
   * @return Temperature
   */
  public function getTemperature()
  {
    return $this->temperature;
  }
  /**
   * The current thunderstorm probability (values from 0 to 100). **Note:** This
   * field is omitted from the response for locations in Japan and South Korea.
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
   * The time zone at the requested location.
   *
   * @param TimeZone $timeZone
   */
  public function setTimeZone(TimeZone $timeZone)
  {
    $this->timeZone = $timeZone;
  }
  /**
   * @return TimeZone
   */
  public function getTimeZone()
  {
    return $this->timeZone;
  }
  /**
   * The current ultraviolet (UV) index.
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
   * The current visibility. **Note:** This field returns an empty object for
   * locations in Japan and South Korea.
   *
   * @param Visibility $visibility
   */
  public function setVisibility(Visibility $visibility)
  {
    $this->visibility = $visibility;
  }
  /**
   * @return Visibility
   */
  public function getVisibility()
  {
    return $this->visibility;
  }
  /**
   * The current weather condition.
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
   * The current wind conditions.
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
  /**
   * The current wind chill, air temperature exposed on the skin. **Note:** For
   * locations in Japan and South Korea, `windChill` is returned for very low
   * temperatures and omitted otherwise.
   *
   * @param Temperature $windChill
   */
  public function setWindChill(Temperature $windChill)
  {
    $this->windChill = $windChill;
  }
  /**
   * @return Temperature
   */
  public function getWindChill()
  {
    return $this->windChill;
  }
}

// Adding a class alias for backwards compatibility with the previous class name.
class_alias(LookupCurrentConditionsResponse::class, 'Google_Service_Weather_LookupCurrentConditionsResponse');
