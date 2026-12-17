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

use Google\Service\BusinessProfileReviews\BusinessprofilereviewsEmpty;
use Google\Service\BusinessProfileReviews\ListReviewsResponse;
use Google\Service\BusinessProfileReviews\Review;
use Google\Service\BusinessProfileReviews\ReviewReply;

/**
 * The "reviews" collection of methods.
 * Typical usage is:
 *  <code>
 *   $businessprofilereviewsService = new Google\Service\BusinessProfileReviews(...);
 *   $reviews = $businessprofilereviewsService->locations_reviews;
 *  </code>
 */
class LocationsReviews extends \Google\Service\Resource
{
  /**
   * Deletes the response to the specified review. This operation is only valid if
   * the specified location is verified. Returns `FAILED_PRECONDITION` if the
   * location is not verified. (reviews.deleteReply)
   *
   * @param string $name Required. The name of the review reply to delete.
   * @param array $optParams Optional parameters.
   * @return BusinessprofilereviewsEmpty
   * @throws \Google\Service\Exception
   */
  public function deleteReply($name, $optParams = [])
  {
    $params = ['name' => $name];
    $params = array_merge($params, $optParams);
    return $this->call('deleteReply', [$params], BusinessprofilereviewsEmpty::class);
  }
  /**
   * Returns the specified review. Returns `NOT_FOUND` if the review does not
   * exist, has been deleted, or belongs to a location that is not verified.
   * (reviews.get)
   *
   * @param string $name Required. The name of the review to fetch.
   * @param array $optParams Optional parameters.
   * @return Review
   * @throws \Google\Service\Exception
   */
  public function get($name, $optParams = [])
  {
    $params = ['name' => $name];
    $params = array_merge($params, $optParams);
    return $this->call('get', [$params], Review::class);
  }
  /**
   * Returns the paginated list of reviews for the specified location. For a
   * location that is not verified, the list is empty.
   * (reviews.listLocationsReviews)
   *
   * @param string $parent Required. The name of the location to fetch reviews
   * for.
   * @param array $optParams Optional parameters.
   *
   * @opt_param string orderBy Optional. Specifies the field to sort reviews by.
   * If unspecified, the order of reviews returned will default to `update_time
   * desc`. Valid orders to sort by are `rating`, `rating desc` and `update_time
   * desc`.
   * @opt_param int pageSize Optional. How many reviews to fetch per page. The
   * maximum `page_size` is 50.
   * @opt_param string pageToken Optional. If specified, it fetches the next page
   * of reviews.
   * @return ListReviewsResponse
   * @throws \Google\Service\Exception
   */
  public function listLocationsReviews($parent, $optParams = [])
  {
    $params = ['parent' => $parent];
    $params = array_merge($params, $optParams);
    return $this->call('list', [$params], ListReviewsResponse::class);
  }
  /**
   * Updates the reply to the specified review. A reply is created if one does not
   * exist. Returns `NOT_FOUND` if the location is not verified. The returned
   * reply does not include the moderation state (`review_reply_state`) or policy
   * violation; read the review with `GetReview`, `ListReviews`, or
   * `SearchReviews` to get them. (reviews.updateReply)
   *
   * @param string $name Identifier. The resource name of the review reply.
   * Format: locations/{location}/reviews/{review}/reply
   * @param ReviewReply $postBody
   * @param array $optParams Optional parameters.
   *
   * @opt_param string updateMask Optional. Update mask.
   * @return ReviewReply
   * @throws \Google\Service\Exception
   */
  public function updateReply($name, ReviewReply $postBody, $optParams = [])
  {
    $params = ['name' => $name, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('updateReply', [$params], ReviewReply::class);
  }
}

// Adding a class alias for backwards compatibility with the previous class name.
class_alias(LocationsReviews::class, 'Google_Service_BusinessProfileReviews_Resource_LocationsReviews');
