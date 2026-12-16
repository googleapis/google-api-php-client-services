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

use Google\Service\Weather\LookupCurrentConditionsResponse;

/**
 * The "currentConditions" collection of methods.
 * Typical usage is:
 *  <code>
 *   $weatherService = new Google\Service\Weather(...);
 *   $currentConditions = $weatherService->currentConditions;
 *  </code>
 */
class CurrentConditions extends \Google\Service\Resource
{
  /**
   * Returns the current weather conditions at a given location.
   * (currentConditions.lookup)
   *
   * @param array $optParams Optional parameters.
   *
   * @opt_param string languageCode Optional. Allows the client to choose the
   * language for the response. If data cannot be provided for that language, the
   * API uses the closest match. Allowed values rely on the IETF BCP-47 standard.
   * The default value is "en".
   * @opt_param double location.latitude The latitude in degrees. It must be in
   * the range [-90.0, +90.0].
   * @opt_param double location.longitude The longitude in degrees. It must be in
   * the range [-180.0, +180.0].
   * @opt_param string unitsSystem Optional. The units system to use for the
   * returned weather conditions. If not provided, the returned weather conditions
   * will be in the metric system (default = METRIC).
   * @return LookupCurrentConditionsResponse
   * @throws \Google\Service\Exception
   */
  public function lookup($optParams = [])
  {
    $params = [];
    $params = array_merge($params, $optParams);
    return $this->call('lookup', [$params], LookupCurrentConditionsResponse::class);
  }
}

// Adding a class alias for backwards compatibility with the previous class name.
class_alias(CurrentConditions::class, 'Google_Service_Weather_Resource_CurrentConditions');
