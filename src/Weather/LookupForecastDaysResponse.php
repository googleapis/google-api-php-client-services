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

class LookupForecastDaysResponse extends \Google\Collection
{
  protected $collection_key = 'forecastDays';
  protected $forecastDaysType = ForecastDay::class;
  protected $forecastDaysDataType = 'array';
  /**
   * The token to retrieve the next page.
   *
   * @var string
   */
  public $nextPageToken;
  protected $timeZoneType = TimeZone::class;
  protected $timeZoneDataType = '';

  /**
   * The daily forecast records, according to the number of days and page size
   * specified in the request.
   *
   * @param ForecastDay[] $forecastDays
   */
  public function setForecastDays($forecastDays)
  {
    $this->forecastDays = $forecastDays;
  }
  /**
   * @return ForecastDay[]
   */
  public function getForecastDays()
  {
    return $this->forecastDays;
  }
  /**
   * The token to retrieve the next page.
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
class_alias(LookupForecastDaysResponse::class, 'Google_Service_Weather_LookupForecastDaysResponse');
