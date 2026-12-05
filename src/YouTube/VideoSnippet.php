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

class VideoSnippet extends \Google\Collection
{
  /**
   * The resource does not have live broadcast content.
   */
  public const LIVE_BROADCAST_CONTENT_none = 'none';
  /**
   * The live broadcast is upcoming.
   */
  public const LIVE_BROADCAST_CONTENT_upcoming = 'upcoming';
  /**
   * The live broadcast is active.
   */
  public const LIVE_BROADCAST_CONTENT_live = 'live';
  /**
   * The live broadcast has been completed.
   */
  public const LIVE_BROADCAST_CONTENT_completed = 'completed';
  protected $collection_key = 'tags';
  /**
   * The YouTube [video category](https://developers.google.com/youtube/data/ref
   * erence/rest/v3/videoCategories/list) associated with the video. You must
   * set a value for this property if you call [`videos.update`](https://develop
   * ers.google.com/youtube/data/reference/rest/v3/videos/update) and are
   * updating the `snippet` part of a `video` resource.
   *
   * @var string
   */
  public $categoryId;
  /**
   * Output only. The ID that YouTube uses to uniquely identify the channel that
   * the video was uploaded to. This value can change over time, such as when a
   * video is reassigned to a different channel (for example, a topic channel or
   * artist channel).
   *
   * @var string
   */
  public $channelId;
  /**
   * Output only. Channel title for the channel that the video belongs to.
   *
   * @var string
   */
  public $channelTitle;
  /**
   * The language spoken in the video's default audio track.
   *
   * @var string
   */
  public $defaultAudioLanguage;
  /**
   * The language of the text in the `video` resource's `snippet.title` and
   * `snippet.description` properties. This property is required when setting
   * `localizations` on insert, or on update if the video doesn't already have a
   * default language.
   *
   * @var string
   */
  public $defaultLanguage;
  /**
   * The video's description. The value has a maximum length of 5,000 characters
   * and can contain any valid UTF-8 characters except `<` and `>`. For URLs in
   * the description to render as clickable links in YouTube UIs, the channel
   * must meet platform-level requirements, such as channel verification or
   * having Advanced Features enabled. You can create video chapters by
   * including formatted timestamps (starting at `00:00`) in the description
   * text.
   *
   * @var string
   */
  public $description;
  /**
   * Output only. Indicates if the video is an upcoming or active live
   * broadcast, or `none` if the video is not an upcoming or active live
   * broadcast. For `video` resources, valid returned values are `live`, `none`,
   * and `upcoming` (`completed` is not returned).
   *
   * @var string
   */
  public $liveBroadcastContent;
  protected $localizedType = VideoLocalization::class;
  protected $localizedDataType = '';
  /**
   * The date and time when the video was uploaded.
   *
   * @var string
   */
  public $publishedAt;
  /**
   * A list of keyword tags associated with the video. Tags can contain spaces.
   * The value has a maximum total length of 500 characters, checked before
   * filtering (each single-space separator between tags counts toward the
   * limit, and tags containing spaces count as wrapped in quotation marks,
   * adding 2 characters). Within the 500-character total limit, tags longer
   * than 100 characters, single-character ASCII or Latin-1 tags, and duplicates
   * are silently dropped without returning an error.
   *
   * @var string[]
   */
  public $tags;
  protected $thumbnailsType = ThumbnailDetails::class;
  protected $thumbnailsDataType = '';
  /**
   * The video's title. The value has a maximum length of 100 characters and can
   * contain any valid UTF-8 characters except `<` and `>`. You must set a value
   * for this property if you call [`videos.update`](https://developers.google.c
   * om/youtube/data/reference/rest/v3/videos/update) and are updating the
   * `snippet` part of a `video` resource.
   *
   * @var string
   */
  public $title;

  /**
   * The YouTube [video category](https://developers.google.com/youtube/data/ref
   * erence/rest/v3/videoCategories/list) associated with the video. You must
   * set a value for this property if you call [`videos.update`](https://develop
   * ers.google.com/youtube/data/reference/rest/v3/videos/update) and are
   * updating the `snippet` part of a `video` resource.
   *
   * @param string $categoryId
   */
  public function setCategoryId($categoryId)
  {
    $this->categoryId = $categoryId;
  }
  /**
   * @return string
   */
  public function getCategoryId()
  {
    return $this->categoryId;
  }
  /**
   * Output only. The ID that YouTube uses to uniquely identify the channel that
   * the video was uploaded to. This value can change over time, such as when a
   * video is reassigned to a different channel (for example, a topic channel or
   * artist channel).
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
   * Output only. Channel title for the channel that the video belongs to.
   *
   * @param string $channelTitle
   */
  public function setChannelTitle($channelTitle)
  {
    $this->channelTitle = $channelTitle;
  }
  /**
   * @return string
   */
  public function getChannelTitle()
  {
    return $this->channelTitle;
  }
  /**
   * The language spoken in the video's default audio track.
   *
   * @param string $defaultAudioLanguage
   */
  public function setDefaultAudioLanguage($defaultAudioLanguage)
  {
    $this->defaultAudioLanguage = $defaultAudioLanguage;
  }
  /**
   * @return string
   */
  public function getDefaultAudioLanguage()
  {
    return $this->defaultAudioLanguage;
  }
  /**
   * The language of the text in the `video` resource's `snippet.title` and
   * `snippet.description` properties. This property is required when setting
   * `localizations` on insert, or on update if the video doesn't already have a
   * default language.
   *
   * @param string $defaultLanguage
   */
  public function setDefaultLanguage($defaultLanguage)
  {
    $this->defaultLanguage = $defaultLanguage;
  }
  /**
   * @return string
   */
  public function getDefaultLanguage()
  {
    return $this->defaultLanguage;
  }
  /**
   * The video's description. The value has a maximum length of 5,000 characters
   * and can contain any valid UTF-8 characters except `<` and `>`. For URLs in
   * the description to render as clickable links in YouTube UIs, the channel
   * must meet platform-level requirements, such as channel verification or
   * having Advanced Features enabled. You can create video chapters by
   * including formatted timestamps (starting at `00:00`) in the description
   * text.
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
   * Output only. Indicates if the video is an upcoming or active live
   * broadcast, or `none` if the video is not an upcoming or active live
   * broadcast. For `video` resources, valid returned values are `live`, `none`,
   * and `upcoming` (`completed` is not returned).
   *
   * Accepted values: none, upcoming, live, completed
   *
   * @param self::LIVE_BROADCAST_CONTENT_* $liveBroadcastContent
   */
  public function setLiveBroadcastContent($liveBroadcastContent)
  {
    $this->liveBroadcastContent = $liveBroadcastContent;
  }
  /**
   * @return self::LIVE_BROADCAST_CONTENT_*
   */
  public function getLiveBroadcastContent()
  {
    return $this->liveBroadcastContent;
  }
  /**
   * Output only. Localized snippet selected with the `hl` parameter, containing
   * either a localized title and description or the default-language metadata.
   * Localized text is returned if the `videos.list` request specifies a
   * supported `hl` value and localization is available in that language.
   * Otherwise, default-language metadata is returned. Use the `localizations`
   * object to add, update, or delete localized metadata.
   *
   * @param VideoLocalization $localized
   */
  public function setLocalized(VideoLocalization $localized)
  {
    $this->localized = $localized;
  }
  /**
   * @return VideoLocalization
   */
  public function getLocalized()
  {
    return $this->localized;
  }
  /**
   * The date and time when the video was uploaded.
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
   * A list of keyword tags associated with the video. Tags can contain spaces.
   * The value has a maximum total length of 500 characters, checked before
   * filtering (each single-space separator between tags counts toward the
   * limit, and tags containing spaces count as wrapped in quotation marks,
   * adding 2 characters). Within the 500-character total limit, tags longer
   * than 100 characters, single-character ASCII or Latin-1 tags, and duplicates
   * are silently dropped without returning an error.
   *
   * @param string[] $tags
   */
  public function setTags($tags)
  {
    $this->tags = $tags;
  }
  /**
   * @return string[]
   */
  public function getTags()
  {
    return $this->tags;
  }
  /**
   * Output only. A map of thumbnail images associated with the video. For each
   * object in the map, the key is the name of the thumbnail image, and the
   * value is an object that contains other information about the thumbnail.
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
   * The video's title. The value has a maximum length of 100 characters and can
   * contain any valid UTF-8 characters except `<` and `>`. You must set a value
   * for this property if you call [`videos.update`](https://developers.google.c
   * om/youtube/data/reference/rest/v3/videos/update) and are updating the
   * `snippet` part of a `video` resource.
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
class_alias(VideoSnippet::class, 'Google_Service_YouTube_VideoSnippet');
