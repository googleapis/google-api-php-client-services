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

class LookupForecastHoursResponse extends \Google\Collection
{
  protected $collection_key = 'forecastHours';
  protected $forecastHoursType = ForecastHour::class;
  protected $forecastHoursDataType = 'array';
  /**
   * The token to retrieve the next page. **Note:** For locations in Japan and
   * South Korea, pagination terminates after 72 hours of forecast data have
   * been returned.
   *
   * @var string
   */
  public $nextPageToken;
  protected $timeZoneType = TimeZone::class;
  protected $timeZoneDataType = '';

  /**
   * The hourly forecast records, according to the number of hours and page size
   * specified in the request.
   *
   * @param ForecastHour[] $forecastHours
   */
  public function setForecastHours($forecastHours)
  {
    $this->forecastHours = $forecastHours;
  }
  /**
   * @return ForecastHour[]
   */
  public function getForecastHours()
  {
    return $this->forecastHours;
  }
  /**
   * The token to retrieve the next page. **Note:** For locations in Japan and
   * South Korea, pagination terminates after 72 hours of forecast data have
   * been returned.
   *
   * @param string $nextPageToken
   */
  public function setNextPageToken($nextPageToken)
  {
    $this->nextPageToken = $nextPageToken;
  }
  /**
   * @return string
   */
  public function getNextPageToken()
  {
    return $this->nextPageToken;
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
}

// Adding a class alias for backwards compatibility with the previous class name.
class_alias(LookupForecastHoursResponse::class, 'Google_Service_Weather_LookupForecastHoursResponse');
