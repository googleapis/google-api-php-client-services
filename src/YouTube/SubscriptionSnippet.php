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

class SubscriptionSnippet extends \Google\Model
{
  /**
   * The ID that YouTube uses to uniquely identify the subscriber's channel. The
   * `snippet.resourceId` object identifies the channel that the user subscribed
   * to. In `subscriptions.insert` requests, if this property is specified, it
   * must match the authenticated user's channel ID.
   *
   * @var string
   */
  public $channelId;
  /**
   * Output only. The subscription's details.
   *
   * @var string
   */
  public $description;
  /**
   * The date and time that the subscription was created.
   *
   * @var string
   */
  public $publishedAt;
  protected $resourceIdType = ResourceId::class;
  protected $resourceIdDataType = '';
  protected $thumbnailsType = ThumbnailDetails::class;
  protected $thumbnailsDataType = '';
  /**
   * Output only. The subscription's title.
   *
   * @var string
   */
  public $title;

  /**
   * The ID that YouTube uses to uniquely identify the subscriber's channel. The
   * `snippet.resourceId` object identifies the channel that the user subscribed
   * to. In `subscriptions.insert` requests, if this property is specified, it
   * must match the authenticated user's channel ID.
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
   * Output only. The subscription's details.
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
   * The date and time that the subscription was created.
   *
   * @param string $publishedAt
   */
  public function setPublishedAt($publishedAt)
  {
    $this->publishedAt = $publishedAt;
  }
  /**
   * @return string
   */
  public function getPublishedAt()
  {
    return $this->publishedAt;
  }
  /**
   * The `resourceId` object contains information about the channel that the
   * user subscribed to. For subscriptions, `resourceId.kind` is always
   * `"youtube#channel"` and `resourceId.channelId` identifies the subscribed
   * channel (`videoId` and `playlistId` aren't used). In `subscriptions.insert`
   * requests, `snippet.resourceId.channelId` is required.
   *
   * @param ResourceId $resourceId
   */
  public function setResourceId(ResourceId $resourceId)
  {
    $this->resourceId = $resourceId;
  }
  /**
   * @return ResourceId
   */
  public function getResourceId()
  {
    return $this->resourceId;
  }
  /**
   * Output only. A map of thumbnail images associated with the subscribed
   * channel. For each object in the map, the key is the name of the thumbnail
   * image, and the value is an object that contains the image URL.
   * Subscriptions populate only the `default` (88x88 px), `medium` (240x240
   * px), and `high` (800x800 px) `url` fields without `width` or `height`
   * values.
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
   * Output only. The subscription's title.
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
class_alias(SubscriptionSnippet::class, 'Google_Service_YouTube_SubscriptionSnippet');
