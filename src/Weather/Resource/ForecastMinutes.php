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

namespace Google\Service\Weather\Resource;

use Google\Service\Weather\LookupForecastMinutesResponse;

/**
 * The "minutes" collection of methods.
 * Typical usage is:
 *  <code>
 *   $weatherService = new Google\Service\Weather(...);
 *   $minutes = $weatherService->forecast_minutes;
 *  </code>
 */
class ForecastMinutes extends \Google\Service\Resource
{
  /**
   * Returns minute-level precipitation nowcast events for up to 6 hours.
   * (minutes.lookup)
   *
   * @param array $optParams Optional parameters.
   *
   * @opt_param double location.latitude The latitude in degrees. It must be in
   * the range [-90.0, +90.0].
   * @opt_param double location.longitude The longitude in degrees. It must be in
   * the range [-180.0, +180.0].
   * @opt_param int pageSize Optional. The maximum number of forecast records to
   * return per page.
   * @opt_param string pageToken Optional. A page token received from a previous
   * request. It is used to retrieve the subsequent page.
   * @opt_param string unitsSystem Optional. The units system to use for the
   * returned weather conditions. If not provided, the returned weather conditions
   * will be in the metric system (default = METRIC).
   * @return LookupForecastMinutesResponse
   * @throws \Google\Service\Exception
   */
  public function lookup($optParams = [])
  {
    $params = [];
    $params = array_merge($params, $optParams);
    return $this->call('lookup', [$params], LookupForecastMinutesResponse::class);
  }
}

// Adding a class alias for backwards compatibility with the previous class name.
class_alias(ForecastMinutes::class, 'Google_Service_Weather_Resource_ForecastMinutes');
