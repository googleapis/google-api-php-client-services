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

class ReviewSummary extends \Google\Model
{
  /**
   * Output only. The average star rating of all reviews for this location on a
   * scale of 1.0 to 5.0, where 5.0 is the highest rating. The value is precise
   * up to one decimal place (e.g. 4.2).
   *
   * @var 
   */
  public $averageRating;
  /**
   * Identifier. The resource name of the review summary. Format:
   * locations/{location}/reviewSummary
   *
   * @var string
   */
  public $name;
  /**
   * Output only. The total number of reviews for this location.
   *
   * @var int
   */
  public $reviewCount;

  public function setAverageRating($averageRating)
  {
    $this->averageRating = $averageRating;
  }
  public function getAverageRating()
  {
    return $this->averageRating;
  }
  /**
   * Identifier. The resource name of the review summary. Format:
   * locations/{location}/reviewSummary
   *
   * @param string $name
   */
  public function setName($name)
  {
    $this->name = $name;
  }
  /**
   * @return string
   */
  public function getName()
  {
    return $this->name;
  }
  /**
   * Output only. The total number of reviews for this location.
   *
   * @param int $reviewCount
   */
  public function setReviewCount($reviewCount)
  {
    $this->reviewCount = $reviewCount;
  }
  /**
   * @return int
   */
  public function getReviewCount()
  {
    return $this->reviewCount;
  }
}

// Adding a class alias for backwards compatibility with the previous class name.
class_alias(ReviewSummary::class, 'Google_Service_BusinessProfileReviews_ReviewSummary');
