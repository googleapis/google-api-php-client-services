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

namespace Google\Service\Walletobjects\Resource;

use Google\Service\Walletobjects\QueryAnalyticsResponse;

/**
 * The "analytics" collection of methods.
 * Typical usage is:
 *  <code>
 *   $walletobjectsService = new Google\Service\Walletobjects(...);
 *   $analytics = $walletobjectsService->analytics;
 *  </code>
 */
class Analytics extends \Google\Service\Resource
{
  /**
   * Returns analytics for a particular class over a requested date range.
   * (analytics.queryAnalytics)
   *
   * @param string $issuerId Required. The ID of the issuer account.
   * @param array $optParams Optional parameters.
   *
   * @opt_param string classId Required. The ID of the class. Analytics data is
   * queried on a per-class basis. Class IDs should follow the format
   * `issuerID.identifier` where `issuerID` is issued by Google and `identifier`
   * is chosen by you.
   * @opt_param int endDate.day Day of a month. Must be from 1 to 31 and valid for
   * the year and month, or 0 to specify a year by itself or a year and month
   * where the day isn't significant.
   * @opt_param int endDate.month Month of a year. Must be from 1 to 12, or 0 to
   * specify a year without a month and day.
   * @opt_param int endDate.year Year of the date. Must be from 1 to 9999, or 0 to
   * specify a date without a year.
   * @opt_param int startDate.day Day of a month. Must be from 1 to 31 and valid
   * for the year and month, or 0 to specify a year by itself or a year and month
   * where the day isn't significant.
   * @opt_param int startDate.month Month of a year. Must be from 1 to 12, or 0 to
   * specify a year without a month and day.
   * @opt_param int startDate.year Year of the date. Must be from 1 to 9999, or 0
   * to specify a date without a year.
   * @return QueryAnalyticsResponse
   * @throws \Google\Service\Exception
   */
  public function queryAnalytics($issuerId, $optParams = [])
  {
    $params = ['issuerId' => $issuerId];
    $params = array_merge($params, $optParams);
    return $this->call('queryAnalytics', [$params], QueryAnalyticsResponse::class);
  }
}

// Adding a class alias for backwards compatibility with the previous class name.
class_alias(Analytics::class, 'Google_Service_Walletobjects_Resource_Analytics');
