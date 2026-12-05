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

class ChannelSnippet extends \Google\Model
{
  /**
   * The country with which the channel is associated. Set this value using
   * `brandingSettings.channel.country`.
   *
   * @var string
   */
  public $country;
  /**
   * The channel's custom URL (`@handle` or legacy custom URL). The [YouTube
   * Help Center](https://support.google.com/youtube/answer/2657968) explains
   * custom URLs and handles.
   *
   * @var string
   */
  public $customUrl;
  /**
   * The language of the channel's default title and description.
   *
   * @var string
   */
  public $defaultLanguage;
  /**
   * The description of the channel. The property value has a maximum length of
   * 1,000 characters.
   *
   * @var string
   */
  public $description;
  protected $localizedType = ChannelLocalization::class;
  protected $localizedDataType = '';
  /**
   * The date and time that the channel was created.
   *
   * @var string
   */
  public $publishedAt;
  protected $thumbnailsType = ThumbnailDetails::class;
  protected $thumbnailsDataType = '';
  /**
   * The channel's title.
   *
   * @var string
   */
  public $title;

  /**
   * The country with which the channel is associated. Set this value using
   * `brandingSettings.channel.country`.
   *
   * @param string $country
   */
  public function setCountry($country)
  {
    $this->country = $country;
  }
  /**
   * @return string
   */
  public function getCountry()
  {
    return $this->country;
  }
  /**
   * The channel's custom URL (`@handle` or legacy custom URL). The [YouTube
   * Help Center](https://support.google.com/youtube/answer/2657968) explains
   * custom URLs and handles.
   *
   * @param string $customUrl
   */
  public function setCustomUrl($customUrl)
  {
    $this->customUrl = $customUrl;
  }
  /**
   * @return string
   */
  public function getCustomUrl()
  {
    return $this->customUrl;
  }
  /**
   * The language of the channel's default title and description.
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
   * The description of the channel. The property value has a maximum length of
   * 1,000 characters.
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
   * Localized title and description, read-only. This object contains the
   * localized metadata for the language requested in the `hl` parameter, or
   * falls back to the channel's `defaultLanguage` if no matching localization
   * exists in `localizations`.
   *
   * @param ChannelLocalization $localized
   */
  public function setLocalized(ChannelLocalization $localized)
  {
    $this->localized = $localized;
  }
  /**
   * @return ChannelLocalization
   */
  public function getLocalized()
  {
    return $this->localized;
  }
  /**
   * The date and time that the channel was created.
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
   * A map of thumbnail images associated with the channel. For each object in
   * the map, the key is the name of the thumbnail image, and the value is an
   * object that contains other information about the thumbnail. Valid key
   * values are `default` (88px wide and 88px tall), `medium` (240px wide and
   * 240px tall), and `high` (800px wide and 800px tall). When displaying
   * thumbnails in your application, use the image URLs exactly as returned in
   * API responses. Channel thumbnail URLs use the `https` domain; loading them
   * over `http` might fail. Thumbnail images might be empty for newly created
   * channels and can take up to one day to populate.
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
   * The channel's title.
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
class_alias(ChannelSnippet::class, 'Google_Service_YouTube_ChannelSnippet');
