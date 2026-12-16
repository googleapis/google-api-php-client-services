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

class LookupPublicAlertsResponse extends \Google\Collection
{
  protected $collection_key = 'weatherAlerts';
  /**
   * A token that can be sent as `page_token` to retrieve the next page. If this
   * field is omitted, there are no subsequent pages.
   *
   * @var string
   */
  public $nextPageToken;
  /**
   * The ISO_3166-1 alpha-2 code of the region corresponding to the location
   * provided in the request. The region is stated using ISO_3166-1_alpha-2.
   *
   * @var string
   */
  public $regionCode;
  protected $weatherAlertsType = PublicAlerts::class;
  protected $weatherAlertsDataType = 'array';

  /**
   * A token that can be sent as `page_token` to retrieve the next page. If this
   * field is omitted, there are no subsequent pages.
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
   * The ISO_3166-1 alpha-2 code of the region corresponding to the location
   * provided in the request. The region is stated using ISO_3166-1_alpha-2.
   *
   * @param string $regionCode
   */
  public function setRegionCode($regionCode)
  {
    $this->regionCode = $regionCode;
  }
  /**
   * @return string
   */
  public function getRegionCode()
  {
    return $this->regionCode;
  }
  /**
   * The public weather alert records, according to the number of alerts and
   * page size specified in the request.
   *
   * @param PublicAlerts[] $weatherAlerts
   */
  public function setWeatherAlerts($weatherAlerts)
  {
    $this->weatherAlerts = $weatherAlerts;
  }
  /**
   * @return PublicAlerts[]
   */
  public function getWeatherAlerts()
  {
    return $this->weatherAlerts;
  }
}

// Adding a class alias for backwards compatibility with the previous class name.
class_alias(LookupPublicAlertsResponse::class, 'Google_Service_Weather_LookupPublicAlertsResponse');
