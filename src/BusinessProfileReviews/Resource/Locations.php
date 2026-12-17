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

namespace Google\Service\BusinessProfileReviews\Resource;

use Google\Service\BusinessProfileReviews\ReviewSummary;
use Google\Service\BusinessProfileReviews\SearchReviewsResponse;

/**
 * The "locations" collection of methods.
 * Typical usage is:
 *  <code>
 *   $businessprofilereviewsService = new Google\Service\BusinessProfileReviews(...);
 *   $locations = $businessprofilereviewsService->locations;
 *  </code>
 */
class Locations extends \Google\Service\Resource
{
  /**
   * Returns the review summary for the specified location. For a location that is
   * not verified, the summary has an average rating and a review count of 0.
   * (locations.getReviewSummary)
   *
   * @param string $name Required. The name of the review summary to fetch.
   * Format: locations/{location}/reviewSummary
   * @param array $optParams Optional parameters.
   * @return ReviewSummary
   * @throws \Google\Service\Exception
   */
  public function getReviewSummary($name, $optParams = [])
  {
    $params = ['name' => $name];
    $params = array_merge($params, $optParams);
    return $this->call('getReviewSummary', [$params], ReviewSummary::class);
  }
  /**
   * Returns paginated list of reviews for multiple locations across an account.
   * (locations.searchReviews)
   *
   * @param array $optParams Optional parameters.
   *
   * @opt_param string account Required. The name of the account from which to
   * retrieve a list of reviews across multiple locations.
   * @opt_param string locationNames Required. A collection of locations to fetch
   * reviews for, specified by their names.
   * @opt_param string orderBy Optional. Specifies the field to sort reviews by.
   * If unspecified, the order of reviews returned will default to `update_time
   * desc`. Valid orders to sort by are `rating`, `rating desc` and `update_time
   * desc`. `rating` will return reviews in ascending order. `update_time` (i.e.
   * ascending order) is not supported.
   * @opt_param int pageSize Optional. How many reviews to fetch per page. The
   * default value is 50.
   * @opt_param string pageToken Optional. If specified, it fetches the next page
   * of reviews.
   * @return SearchReviewsResponse
   * @throws \Google\Service\Exception
   */
  public function searchReviews($optParams = [])
  {
    $params = [];
    $params = array_merge($params, $optParams);
    return $this->call('searchReviews', [$params], SearchReviewsResponse::class);
  }
}

// Adding a class alias for backwards compatibility with the previous class name.
class_alias(Locations::class, 'Google_Service_BusinessProfileReviews_Resource_Locations');
