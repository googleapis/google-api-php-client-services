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

class ForecastHour extends \Google\Model
{
  protected $airPressureType = AirPressure::class;
  protected $airPressureDataType = '';
  /**
   * The forecasted percentage of the sky covered by clouds (values from 0 to
   * 100). **Note:** This field is omitted from the response for locations in
   * Japan and South Korea.
   *
   * @var int
   */
  public $cloudCover;
  protected $dewPointType = Temperature::class;
  protected $dewPointDataType = '';
  protected $displayDateTimeType = DateTime::class;
  protected $displayDateTimeDataType = '';
  protected $feelsLikeTemperatureType = Temperature::class;
  protected $feelsLikeTemperatureDataType = '';
  protected $heatIndexType = Temperature::class;
  protected $heatIndexDataType = '';
  protected $iceThicknessType = IceThickness::class;
  protected $iceThicknessDataType = '';
  protected $intervalType = Interval::class;
  protected $intervalDataType = '';
  /**
   * True if this hour is between the local sunrise (inclusive) and sunset
   * (exclusive) times. Otherwise, it is nighttime (between the sunset and the
   * next sunrise). Note: this hour will be considered as daytime or nighttime
   * if the interval intersects with the local sunrise and sunset times
   * respectively (e.g.: if the interval is from 5am to 6am and sunrise is at
   * 5:59am, then is_daytime will be true).
   *
   * @var bool
   */
  public $isDaytime;
  protected $precipitationType = Precipitation::class;
  protected $precipitationDataType = '';
  /**
   * The forecasted percent of relative humidity (values from 0 to 100).
   *
   * @var int
   */
  public $relativeHumidity;
  protected $temperatureType = Temperature::class;
  protected $temperatureDataType = '';
  /**
   * The forecasted thunderstorm probability (values from 0 to 100). **Note:**
   * This field is omitted from the response for locations in Japan and South
   * Korea.
   *
   * @var int
   */
  public $thunderstormProbability;
  /**
   * The forecasted ultraviolet (UV) index.
   *
   * @var int
   */
  public $uvIndex;
  protected $visibilityType = Visibility::class;
  protected $visibilityDataType = '';
  protected $weatherConditionType = WeatherCondition::class;
  protected $weatherConditionDataType = '';
  protected $wetBulbTemperatureType = Temperature::class;
  protected $wetBulbTemperatureDataType = '';
  protected $windType = Wind::class;
  protected $windDataType = '';
  protected $windChillType = Temperature::class;
  protected $windChillDataType = '';

  /**
   * The forecasted air pressure conditions.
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
   * The forecasted percentage of the sky covered by clouds (values from 0 to
   * 100). **Note:** This field is omitted from the response for locations in
   * Japan and South Korea.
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
   * The forecasted dew point temperature.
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
   * The local date and time in the time zone of the location (civil time) which
   * this hourly forecast is calculated for. This field may be used for display
   * purposes on the client. Note: this date will consist of the year, month,
   * day, hour and offset from UTC.
   *
   * @param DateTime $displayDateTime
   */
  public function setDisplayDateTime(DateTime $displayDateTime)
  {
    $this->displayDateTime = $displayDateTime;
  }
  /**
   * @return DateTime
   */
  public function getDisplayDateTime()
  {
    return $this->displayDateTime;
  }
  /**
   * The measure of how the temperature will feel like at the requested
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
   * The forecasted heat index temperature. **Note:** For locations in Japan and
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
   * The forecasted ice thickness.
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
   * The one hour interval (in UTC time) this forecast data is valid for (the
   * timestamps are rounded down to the closest hour).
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
   * True if this hour is between the local sunrise (inclusive) and sunset
   * (exclusive) times. Otherwise, it is nighttime (between the sunset and the
   * next sunrise). Note: this hour will be considered as daytime or nighttime
   * if the interval intersects with the local sunrise and sunset times
   * respectively (e.g.: if the interval is from 5am to 6am and sunrise is at
   * 5:59am, then is_daytime will be true).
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
   * The forecasted precipitation probability and amount of precipitation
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
   * The forecasted temperature.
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
   * The forecasted thunderstorm probability (values from 0 to 100). **Note:**
   * This field is omitted from the response for locations in Japan and South
   * Korea.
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
   * The forecasted ultraviolet (UV) index.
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
   * The forecasted visibility. **Note:** This field returns an empty object for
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
   * The foreacasted weather condition.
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
   * The forecasted wet bulb temperature, lowest temperature achievable by
   * evaporating water.
   *
   * @param Temperature $wetBulbTemperature
   */
  public function setWetBulbTemperature(Temperature $wetBulbTemperature)
  {
    $this->wetBulbTemperature = $wetBulbTemperature;
  }
  /**
   * @return Temperature
   */
  public function getWetBulbTemperature()
  {
    return $this->wetBulbTemperature;
  }
  /**
   * The forecasted wind conditions.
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
   * The forecasted wind chill, air temperature exposed on the skin. **Note:**
   * For locations in Japan and South Korea, `windChill` is returned for very
   * low temperatures and omitted otherwise.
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
class_alias(ForecastHour::class, 'Google_Service_Weather_ForecastHour');
