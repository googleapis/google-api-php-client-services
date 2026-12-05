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

class PlaylistSnippet extends \Google\Collection
{
  protected $collection_key = 'tags';
  /**
   * Output only. The ID that YouTube uses to uniquely identify the channel that
   * published the playlist.
   *
   * @var string
   */
  public $channelId;
  /**
   * Output only. The channel title of the channel that the playlist belongs to.
   *
   * @var string
   */
  public $channelTitle;
  /**
   * The language of the text in the `playlist` resource's `snippet.title` and
   * `snippet.description` properties, specified as a [BCP-47](https://www.rfc-
   * editor.org/info/bcp47/) language code. Required whenever `localizations` is
   * included in the `part` parameter on `playlists.insert` and
   * `playlists.update` requests.
   *
   * @var string
   */
  public $defaultLanguage;
  /**
   * The playlist's description. The description can be up to 5,000 characters
   * long and can't contain HTML tags.
   *
   * @var string
   */
  public $description;
  protected $localizedType = PlaylistLocalization::class;
  protected $localizedDataType = '';
  /**
   * The date and time that the playlist was created.
   *
   * @var string
   */
  public $publishedAt;
  /**
   * Deprecated: Keyword tags associated with the playlist. YouTube no longer
   * supports playlist keyword tags.
   *
   * @deprecated
   * @var string[]
   */
  public $tags;
  /**
   * Note: if the playlist has a custom thumbnail, this field will not be
   * populated. The video id selected by the user that will be used as the
   * thumbnail of this playlist. This field defaults to the first publicly
   * viewable video in the playlist, if: 1. The user has never selected a video
   * to be the thumbnail of the playlist. 2. The user selects a video to be the
   * thumbnail, and then removes that video from the playlist. 3. The user
   * selects a non-owned video to be the thumbnail, but that video becomes
   * private, or gets deleted.
   *
   * @var string
   */
  public $thumbnailVideoId;
  protected $thumbnailsType = ThumbnailDetails::class;
  protected $thumbnailsDataType = '';
  /**
   * The playlist's title. The title must be 1 to 150 characters long and can't
   * contain HTML tags.
   *
   * @var string
   */
  public $title;

  /**
   * Output only. The ID that YouTube uses to uniquely identify the channel that
   * published the playlist.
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
   * Output only. The channel title of the channel that the playlist belongs to.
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
   * The language of the text in the `playlist` resource's `snippet.title` and
   * `snippet.description` properties, specified as a [BCP-47](https://www.rfc-
   * editor.org/info/bcp47/) language code. Required whenever `localizations` is
   * included in the `part` parameter on `playlists.insert` and
   * `playlists.update` requests.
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
   * The playlist's description. The description can be up to 5,000 characters
   * long and can't contain HTML tags.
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
   * Output only. Contains either a localized title and description for the
   * playlist or the title and description in the playlist's default language.
   * Localized text is returned when a [`playlists.list`](https://developers.goo
   * gle.com/youtube/data/reference/rest/v3/playlists/list) request specifies
   * the `hl` parameter and localized text is available in that language.
   * Otherwise, metadata for the default language is returned. Use the
   * `localizations` object to add, update, or delete localized metadata.
   *
   * @param PlaylistLocalization $localized
   */
  public function setLocalized(PlaylistLocalization $localized)
  {
    $this->localized = $localized;
  }
  /**
   * @return PlaylistLocalization
   */
  public function getLocalized()
  {
    return $this->localized;
  }
  /**
   * The date and time that the playlist was created.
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
   * Deprecated: Keyword tags associated with the playlist. YouTube no longer
   * supports playlist keyword tags.
   *
   * @deprecated
   * @param string[] $tags
   */
  public function setTags($tags)
  {
    $this->tags = $tags;
  }
  /**
   * @deprecated
   * @return string[]
   */
  public function getTags()
  {
    return $this->tags;
  }
  /**
   * Note: if the playlist has a custom thumbnail, this field will not be
   * populated. The video id selected by the user that will be used as the
   * thumbnail of this playlist. This field defaults to the first publicly
   * viewable video in the playlist, if: 1. The user has never selected a video
   * to be the thumbnail of the playlist. 2. The user selects a video to be the
   * thumbnail, and then removes that video from the playlist. 3. The user
   * selects a non-owned video to be the thumbnail, but that video becomes
   * private, or gets deleted.
   *
   * @param string $thumbnailVideoId
   */
  public function setThumbnailVideoId($thumbnailVideoId)
  {
    $this->thumbnailVideoId = $thumbnailVideoId;
  }
  /**
   * @return string
   */
  public function getThumbnailVideoId()
  {
    return $this->thumbnailVideoId;
  }
  /**
   * Output only. A map of thumbnail images associated with the playlist. For
   * each object in the map, the key is the name of the thumbnail image, and the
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
   * The playlist's title. The title must be 1 to 150 characters long and can't
   * contain HTML tags.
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
class_alias(PlaylistSnippet::class, 'Google_Service_YouTube_PlaylistSnippet');
