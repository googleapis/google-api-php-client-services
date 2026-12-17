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

namespace Google\Service\BusinessProfileReviews;

class SearchReviewsResponse extends \Google\Collection
{
  protected $collection_key = 'reviews';
  /**
   * If the number of reviews exceeded the requested page size, this field is
   * populated with a token to fetch the next page of reviews on a subsequent
   * calls. If there are no more reviews, this field will not be present in the
   * response.
   *
   * @var string
   */
  public $nextPageToken;
  protected $reviewsType = Review::class;
  protected $reviewsDataType = 'array';

  /**
   * If the number of reviews exceeded the requested page size, this field is
   * populated with a token to fetch the next page of reviews on a subsequent
   * calls. If there are no more reviews, this field will not be present in the
   * response.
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
   * Reviews with location information.
   *
   * @param Review[] $reviews
   */
  public function setReviews($reviews)
  {
    $this->reviews = $reviews;
  }
  /**
   * @return Review[]
   */
  public function getReviews()
  {
    return $this->reviews;
  }
}

// Adding a class alias for backwards compatibility with the previous class name.
class_alias(SearchReviewsResponse::class, 'Google_Service_BusinessProfileReviews_SearchReviewsResponse');
