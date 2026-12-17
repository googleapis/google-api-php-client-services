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

class Review extends \Google\Collection
{
  protected $collection_key = 'reviewMediaItems';
  /**
   * Output only. The body of the review as plain text with markups (in the
   * original language of the review).
   *
   * @var string
   */
  public $comment;
  /**
   * Output only. The timestamp for when the review was written.
   *
   * @var string
   */
  public $createTime;
  /**
   * Identifier. The resource name. `locations/{location}/reviews/{review}` The
   * unique name for the review locations/reviews
   *
   * @var string
   */
  public $name;
  /**
   * Output only. The encrypted unique identifier.
   *
   * @var string
   */
  public $reviewId;
  protected $reviewMediaItemsType = ReviewMediaItem::class;
  protected $reviewMediaItemsDataType = 'array';
  protected $reviewReplyType = ReviewReply::class;
  protected $reviewReplyDataType = '';
  /**
   * Output only. URL for replying to the review.
   *
   * @var string
   */
  public $reviewReplyUrl;
  protected $reviewerType = Reviewer::class;
  protected $reviewerDataType = '';
  /**
   * Output only. The star rating of the review.
   *
   * @var int
   */
  public $starRating;
  /**
   * Output only. The timestamp for when the review was last modified.
   *
   * @var string
   */
  public $updateTime;

  /**
   * Output only. The body of the review as plain text with markups (in the
   * original language of the review).
   *
   * @param string $comment
   */
  public function setComment($comment)
  {
    $this->comment = $comment;
  }
  /**
   * @return string
   */
  public function getComment()
  {
    return $this->comment;
  }
  /**
   * Output only. The timestamp for when the review was written.
   *
   * @param string $createTime
   */
  public function setCreateTime($createTime)
  {
    $this->createTime = $createTime;
  }
  /**
   * @return string
   */
  public function getCreateTime()
  {
    return $this->createTime;
  }
  /**
   * Identifier. The resource name. `locations/{location}/reviews/{review}` The
   * unique name for the review locations/reviews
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
   * Output only. The encrypted unique identifier.
   *
   * @param string $reviewId
   */
  public function setReviewId($reviewId)
  {
    $this->reviewId = $reviewId;
  }
  /**
   * @return string
   */
  public function getReviewId()
  {
    return $this->reviewId;
  }
  /**
   * Output only. The media items associated with the review.
   *
   * @param ReviewMediaItem[] $reviewMediaItems
   */
  public function setReviewMediaItems($reviewMediaItems)
  {
    $this->reviewMediaItems = $reviewMediaItems;
  }
  /**
   * @return ReviewMediaItem[]
   */
  public function getReviewMediaItems()
  {
    return $this->reviewMediaItems;
  }
  /**
   * Output only. The owner/manager of this location's reply to this review.
   *
   * @param ReviewReply $reviewReply
   */
  public function setReviewReply(ReviewReply $reviewReply)
  {
    $this->reviewReply = $reviewReply;
  }
  /**
   * @return ReviewReply
   */
  public function getReviewReply()
  {
    return $this->reviewReply;
  }
  /**
   * Output only. URL for replying to the review.
   *
   * @param string $reviewReplyUrl
   */
  public function setReviewReplyUrl($reviewReplyUrl)
  {
    $this->reviewReplyUrl = $reviewReplyUrl;
  }
  /**
   * @return string
   */
  public function getReviewReplyUrl()
  {
    return $this->reviewReplyUrl;
  }
  /**
   * Output only. The author of the review.
   *
   * @param Reviewer $reviewer
   */
  public function setReviewer(Reviewer $reviewer)
  {
    $this->reviewer = $reviewer;
  }
  /**
   * @return Reviewer
   */
  public function getReviewer()
  {
    return $this->reviewer;
  }
  /**
   * Output only. The star rating of the review.
   *
   * @param int $starRating
   */
  public function setStarRating($starRating)
  {
    $this->starRating = $starRating;
  }
  /**
   * @return int
   */
  public function getStarRating()
  {
    return $this->starRating;
  }
  /**
   * Output only. The timestamp for when the review was last modified.
   *
   * @param string $updateTime
   */
  public function setUpdateTime($updateTime)
  {
    $this->updateTime = $updateTime;
  }
  /**
   * @return string
   */
  public function getUpdateTime()
  {
    return $this->updateTime;
  }
}

// Adding a class alias for backwards compatibility with the previous class name.
class_alias(Review::class, 'Google_Service_BusinessProfileReviews_Review');
