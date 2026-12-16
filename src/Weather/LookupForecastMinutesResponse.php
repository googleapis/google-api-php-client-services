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

class LookupForecastMinutesResponse extends \Google\Collection
{
  protected $collection_key = 'segments';
  /**
   * The token to retrieve the next page.
   *
   * @var string
   */
  public $nextPageToken;
  protected $overallPredictionTimeframeType = Interval::class;
  protected $overallPredictionTimeframeDataType = '';
  protected $segmentsType = PrecipitationSegment::class;
  protected $segmentsDataType = 'array';
  protected $timeZoneType = TimeZone::class;
  protected $timeZoneDataType = '';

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
   * The overall timeframe for the predictions.
   *
   * @param Interval $overallPredictionTimeframe
   */
  public function setOverallPredictionTimeframe(Interval $overallPredictionTimeframe)
  {
    $this->overallPredictionTimeframe = $overallPredictionTimeframe;
  }
  /**
   * @return Interval
   */
  public function getOverallPredictionTimeframe()
  {
    return $this->overallPredictionTimeframe;
  }
  /**
   * The minute-level prediction segments.
   *
   * @param PrecipitationSegment[] $segments
   */
  public function setSegments($segments)
  {
    $this->segments = $segments;
  }
  /**
   * @return PrecipitationSegment[]
   */
  public function getSegments()
  {
    return $this->segments;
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
class_alias(LookupForecastMinutesResponse::class, 'Google_Service_Weather_LookupForecastMinutesResponse');
