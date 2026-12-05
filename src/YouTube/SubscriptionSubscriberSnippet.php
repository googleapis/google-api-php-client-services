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

class SubscriptionSubscriberSnippet extends \Google\Model
{
  /**
   * Output only. The ID that YouTube assigns to uniquely identify the
   * subscriber's channel.
   *
   * @var string
   */
  public $channelId;
  /**
   * Output only. The description of the subscriber's channel.
   *
   * @var string
   */
  public $description;
  protected $thumbnailsType = ThumbnailDetails::class;
  protected $thumbnailsDataType = '';
  /**
   * Output only. The title of the subscriber's channel.
   *
   * @var string
   */
  public $title;

  /**
   * Output only. The ID that YouTube assigns to uniquely identify the
   * subscriber's channel.
   *
   * @param string $channelId
   */
  public function setChannelId($channelId)
  {
    $this->channelId = $channelId;
  }
  /**
   * @return string
   */
  public function getChannelId()
  {
    return $this->channelId;
  }
  /**
   * Output only. The description of the subscriber's channel.
   *
   * @param string $description
   */
  public function setDescription($description)
  {
    $this->description = $description;
  }
  /**
   * @return string
   */
  public function getDescription()
  {
    return $this->description;
  }
  /**
   * Output only. Thumbnail images for the subscriber's channel. Subscriptions
   * populate only the `default` (88x88 px), `medium` (240x240 px), and `high`
   * (800x800 px) `url` fields without `width` or `height` values.
   *
   * @param ThumbnailDetails $thumbnails
   */
  public function setThumbnails(ThumbnailDetails $thumbnails)
  {
    $this->thumbnails = $thumbnails;
  }
  /**
   * @return ThumbnailDetails
   */
  public function getThumbnails()
  {
    return $this->thumbnails;
  }
  /**
   * Output only. The title of the subscriber's channel.
   *
   * @param string $title
   */
  public function setTitle($title)
  {
    $this->title = $title;
  }
  /**
   * @return string
   */
  public function getTitle()
  {
    return $this->title;
  }
}

// Adding a class alias for backwards compatibility with the previous class name.
class_alias(SubscriptionSubscriberSnippet::class, 'Google_Service_YouTube_SubscriptionSubscriberSnippet');
