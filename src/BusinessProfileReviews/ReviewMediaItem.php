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

class ReviewMediaItem extends \Google\Model
{
  /**
   * Output only. Author-provided label for the `thumbnail_url`.
   *
   * @var string
   */
  public $thumbnailLabel;
  /**
   * Output only. FIFE url for the photo, or video thumbnail if `video_url` is
   * present.
   *
   * @var string
   */
  public $thumbnailUrl;
  /**
   * Output only. Playable video url.
   *
   * @var string
   */
  public $videoUrl;

  /**
   * Output only. Author-provided label for the `thumbnail_url`.
   *
   * @param string $thumbnailLabel
   */
  public function setThumbnailLabel($thumbnailLabel)
  {
    $this->thumbnailLabel = $thumbnailLabel;
  }
  /**
   * @return string
   */
  public function getThumbnailLabel()
  {
    return $this->thumbnailLabel;
  }
  /**
   * Output only. FIFE url for the photo, or video thumbnail if `video_url` is
   * present.
   *
   * @param string $thumbnailUrl
   */
  public function setThumbnailUrl($thumbnailUrl)
  {
    $this->thumbnailUrl = $thumbnailUrl;
  }
  /**
   * @return string
   */
  public function getThumbnailUrl()
  {
    return $this->thumbnailUrl;
  }
  /**
   * Output only. Playable video url.
   *
   * @param string $videoUrl
   */
  public function setVideoUrl($videoUrl)
  {
    $this->videoUrl = $videoUrl;
  }
  /**
   * @return string
   */
  public function getVideoUrl()
  {
    return $this->videoUrl;
  }
}

// Adding a class alias for backwards compatibility with the previous class name.
class_alias(ReviewMediaItem::class, 'Google_Service_BusinessProfileReviews_ReviewMediaItem');
