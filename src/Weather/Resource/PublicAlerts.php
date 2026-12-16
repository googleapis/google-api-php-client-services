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

use Google\Service\Weather\LookupPublicAlertsResponse;

/**
 * The "publicAlerts" collection of methods.
 * Typical usage is:
 *  <code>
 *   $weatherService = new Google\Service\Weather(...);
 *   $publicAlerts = $weatherService->publicAlerts;
 *  </code>
 */
class PublicAlerts extends \Google\Service\Resource
{
  /**
   * Returns public weather alerts for a given location. (publicAlerts.lookup)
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
   * @opt_param int pageSize Optional. The maximum number of public weather alert
   * records to return per page.
   * @opt_param string pageToken Optional. A page token received from a previous
   * `LookupPublicAlerts` call. Provide this to retrieve the subsequent page. When
   * paginating, all other parameters provided to `LookupPublicAlerts` must match
   * the call that provided the page token.
   * @return LookupPublicAlertsResponse
   * @throws \Google\Service\Exception
   */
  public function lookup($optParams = [])
  {
    $params = [];
    $params = array_merge($params, $optParams);
    return $this->call('lookup', [$params], LookupPublicAlertsResponse::class);
  }
}

// Adding a class alias for backwards compatibility with the previous class name.
class_alias(PublicAlerts::class, 'Google_Service_Weather_Resource_PublicAlerts');
