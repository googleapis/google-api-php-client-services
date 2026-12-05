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

namespace Google\Service\YouTube;

class VideoStatistics extends \Google\Model
{
  /**
   * The number of comments for the video.
   *
   * @var string
   */
  public $commentCount;
  /**
   * The number of users who have indicated that they disliked the video by
   * giving it a negative rating. The `statistics.dislikeCount` property was
   * made private as of December 13, 2021. This property is included in an API
   * response only if the API request is authenticated by the video owner. See
   * the [revision history](https://developers.google.com/youtube/data/revision_
   * history#release_notes_12_15_2021) for details.
   *
   * @var string
   */
  public $dislikeCount;
  /**
   * Deprecated: Effective August 28, 2015, the property value is always `0`.
   *
   * @deprecated
   * @var string
   */
  public $favoriteCount;
  /**
   * The number of users who have indicated that they liked the video by giving
   * it a positive rating.
   *
   * @var string
   */
  public $likeCount;
  /**
   * The number of times the video has been viewed. For all video formats (long-
   * form, Live, and Shorts), `viewCount` counts views the moment a video begins
   * to play (includes autoplay, hold the pointer over, and click/tap to play).
   * For all video formats (long-form, Live, and Shorts), `viewCount` includes
   * co-views when multiple people watch together on a television screen.
   *
   * @var string
   */
  public $viewCount;

  /**
   * The number of comments for the video.
   *
   * @param string $commentCount
   */
  public function setCommentCount($commentCount)
  {
    $this->commentCount = $commentCount;
  }
  /**
   * @return string
   */
  public function getCommentCount()
  {
    return $this->commentCount;
  }
  /**
   * The number of users who have indicated that they disliked the video by
   * giving it a negative rating. The `statistics.dislikeCount` property was
   * made private as of December 13, 2021. This property is included in an API
   * response only if the API request is authenticated by the video owner. See
   * the [revision history](https://developers.google.com/youtube/data/revision_
   * history#release_notes_12_15_2021) for details.
   *
   * @param string $dislikeCount
   */
  public function setDislikeCount($dislikeCount)
  {
    $this->dislikeCount = $dislikeCount;
  }
  /**
   * @return string
   */
  public function getDislikeCount()
  {
    return $this->dislikeCount;
  }
  /**
   * Deprecated: Effective August 28, 2015, the property value is always `0`.
   *
   * @deprecated
   * @param string $favoriteCount
   */
  public function setFavoriteCount($favoriteCount)
  {
    $this->favoriteCount = $favoriteCount;
  }
  /**
   * @deprecated
   * @return string
   */
  public function getFavoriteCount()
  {
    return $this->favoriteCount;
  }
  /**
   * The number of users who have indicated that they liked the video by giving
   * it a positive rating.
   *
   * @param string $likeCount
   */
  public function setLikeCount($likeCount)
  {
    $this->likeCount = $likeCount;
  }
  /**
   * @return string
   */
  public function getLikeCount()
  {
    return $this->likeCount;
  }
  /**
   * The number of times the video has been viewed. For all video formats (long-
   * form, Live, and Shorts), `viewCount` counts views the moment a video begins
   * to play (includes autoplay, hold the pointer over, and click/tap to play).
   * For all video formats (long-form, Live, and Shorts), `viewCount` includes
   * co-views when multiple people watch together on a television screen.
   *
   * @param string $viewCount
   */
  public function setViewCount($viewCount)
  {
    $this->viewCount = $viewCount;
  }
  /**
   * @return string
   */
  public function getViewCount()
  {
    return $this->viewCount;
  }
}

// Adding a class alias for backwards compatibility with the previous class name.
class_alias(VideoStatistics::class, 'Google_Service_YouTube_VideoStatistics');
