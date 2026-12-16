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

class ForecastDay extends \Google\Model
{
  protected $daytimeForecastType = ForecastDayPart::class;
  protected $daytimeForecastDataType = '';
  protected $displayDateType = Date::class;
  protected $displayDateDataType = '';
  protected $feelsLikeMaxTemperatureType = Temperature::class;
  protected $feelsLikeMaxTemperatureDataType = '';
  protected $feelsLikeMinTemperatureType = Temperature::class;
  protected $feelsLikeMinTemperatureDataType = '';
  protected $fullDayForecastType = ForecastDayPart::class;
  protected $fullDayForecastDataType = '';
  protected $intervalType = Interval::class;
  protected $intervalDataType = '';
  protected $maxHeatIndexType = Temperature::class;
  protected $maxHeatIndexDataType = '';
  protected $maxTemperatureType = Temperature::class;
  protected $maxTemperatureDataType = '';
  protected $minTemperatureType = Temperature::class;
  protected $minTemperatureDataType = '';
  protected $moonEventsType = MoonEvents::class;
  protected $moonEventsDataType = '';
  protected $nighttimeForecastType = ForecastDayPart::class;
  protected $nighttimeForecastDataType = '';
  protected $sunEventsType = SunEvents::class;
  protected $sunEventsDataType = '';

  /**
   * The forecasted weather conditions for the daytime part of the day (7am to
   * 7pm local time). **Note:** This field is omitted for locations in Japan and
   * South Korea. Use `full_day_forecast` instead.
   *
   * @param ForecastDayPart $daytimeForecast
   */
  public function setDaytimeForecast(ForecastDayPart $daytimeForecast)
  {
    $this->daytimeForecast = $daytimeForecast;
  }
  /**
   * @return ForecastDayPart
   */
  public function getDaytimeForecast()
  {
    return $this->daytimeForecast;
  }
  /**
   * The local date in the time zone of the location (civil time) which this
   * daily forecast is calculated for. This field may be used for display
   * purposes on the client.
   *
   * @param Date $displayDate
   */
  public function setDisplayDate(Date $displayDate)
  {
    $this->displayDate = $displayDate;
  }
  /**
   * @return Date
   */
  public function getDisplayDate()
  {
    return $this->displayDate;
  }
  /**
   * The maximum (high) feels-like temperature throughout the day. **Note:**
   * This field returns an empty object for locations in Japan and South Korea.
   *
   * @param Temperature $feelsLikeMaxTemperature
   */
  public function setFeelsLikeMaxTemperature(Temperature $feelsLikeMaxTemperature)
  {
    $this->feelsLikeMaxTemperature = $feelsLikeMaxTemperature;
  }
  /**
   * @return Temperature
   */
  public function getFeelsLikeMaxTemperature()
  {
    return $this->feelsLikeMaxTemperature;
  }
  /**
   * The minimum (low) feels-like temperature throughout the day. **Note:** This
   * field returns an empty object for locations in Japan and South Korea.
   *
   * @param Temperature $feelsLikeMinTemperature
   */
  public function setFeelsLikeMinTemperature(Temperature $feelsLikeMinTemperature)
  {
    $this->feelsLikeMinTemperature = $feelsLikeMinTemperature;
  }
  /**
   * @return Temperature
   */
  public function getFeelsLikeMinTemperature()
  {
    return $this->feelsLikeMinTemperature;
  }
  /**
   * Output only. The forecasted weather conditions for the full 24-hour day
   * (12am to 12am next day, local time). **Note:** This field is only populated
   * for locations in Japan and South Korea.
   *
   * @param ForecastDayPart $fullDayForecast
   */
  public function setFullDayForecast(ForecastDayPart $fullDayForecast)
  {
    $this->fullDayForecast = $fullDayForecast;
  }
  /**
   * @return ForecastDayPart
   */
  public function getFullDayForecast()
  {
    return $this->fullDayForecast;
  }
  /**
   * The UTC time interval when this forecasted day is starts (inclusive) and
   * ends (exclusive). A day starts at 7am and ends at 7am next day, local time.
   * For example, if the local time zone is UTC-7, then the interval will start
   * at the time `14:00:00.000Z` and end at the same hour the next day.
   * **Note:** For locations in Japan and South Korea, `interval` spans the full
   * 24-hour day from 12am (midnight) to 12am next day, local time, matching
   * `full_day_forecast.interval`.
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
   * The maximum heat index temperature throughout the day. **Note:** This field
   * returns an empty object for locations in Japan and South Korea.
   *
   * @param Temperature $maxHeatIndex
   */
  public function setMaxHeatIndex(Temperature $maxHeatIndex)
  {
    $this->maxHeatIndex = $maxHeatIndex;
  }
  /**
   * @return Temperature
   */
  public function getMaxHeatIndex()
  {
    return $this->maxHeatIndex;
  }
  /**
   * The maximum (high) temperature throughout the day.
   *
   * @param Temperature $maxTemperature
   */
  public function setMaxTemperature(Temperature $maxTemperature)
  {
    $this->maxTemperature = $maxTemperature;
  }
  /**
   * @return Temperature
   */
  public function getMaxTemperature()
  {
    return $this->maxTemperature;
  }
  /**
   * The minimum (low) temperature throughout the day.
   *
   * @param Temperature $minTemperature
   */
  public function setMinTemperature(Temperature $minTemperature)
  {
    $this->minTemperature = $minTemperature;
  }
  /**
   * @return Temperature
   */
  public function getMinTemperature()
  {
    return $this->minTemperature;
  }
  /**
   * The events related to the moon (e.g. moonrise, moonset).
   *
   * @param MoonEvents $moonEvents
   */
  public function setMoonEvents(MoonEvents $moonEvents)
  {
    $this->moonEvents = $moonEvents;
  }
  /**
   * @return MoonEvents
   */
  public function getMoonEvents()
  {
    return $this->moonEvents;
  }
  /**
   * The forecasted weather conditions for the nighttime part of the day (7pm to
   * 7am next day, local time). **Note:** This field is omitted for locations in
   * Japan and South Korea. Use `full_day_forecast` instead.
   *
   * @param ForecastDayPart $nighttimeForecast
   */
  public function setNighttimeForecast(ForecastDayPart $nighttimeForecast)
  {
    $this->nighttimeForecast = $nighttimeForecast;
  }
  /**
   * @return ForecastDayPart
   */
  public function getNighttimeForecast()
  {
    return $this->nighttimeForecast;
  }
  /**
   * The events related to the sun (e.g. sunrise, sunset).
   *
   * @param SunEvents $sunEvents
   */
  public function setSunEvents(SunEvents $sunEvents)
  {
    $this->sunEvents = $sunEvents;
  }
  /**
   * @return SunEvents
   */
  public function getSunEvents()
  {
    return $this->sunEvents;
  }
}

// Adding a class alias for backwards compatibility with the previous class name.
class_alias(ForecastDay::class, 'Google_Service_Weather_ForecastDay');
