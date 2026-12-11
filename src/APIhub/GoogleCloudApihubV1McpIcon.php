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

namespace Google\Service\APIhub;

class GoogleCloudApihubV1McpIcon extends \Google\Collection
{
  /**
   * No theme specified; the icon suits any background.
   */
  public const THEME_THEME_UNSPECIFIED = 'THEME_UNSPECIFIED';
  /**
   * For light backgrounds.
   */
  public const THEME_LIGHT = 'LIGHT';
  /**
   * For dark backgrounds.
   */
  public const THEME_DARK = 'DARK';
  protected $collection_key = 'sizes';
  /**
   * Optional. IANA media type of the icon, for example `image/png`. See
   * https://www.iana.org/assignments/media-types/media-types.xhtml.
   *
   * @var string
   */
  public $mimeType;
  /**
   * Optional. Sizes the icon is available in, each `WIDTHxHEIGHT` in pixels
   * (for example `48x48`) or `any` for scalable formats such as
   * `image/svg+xml`.
   *
   * @var string[]
   */
  public $sizes;
  /**
   * Optional. Theme the icon is designed for.
   *
   * @var string
   */
  public $theme;
  /**
   * Required. URI of the icon. Must use the `https` (with a host) or `data`
   * scheme, at most 50,000 bytes.
   *
   * @var string
   */
  public $uri;

  /**
   * Optional. IANA media type of the icon, for example `image/png`. See
   * https://www.iana.org/assignments/media-types/media-types.xhtml.
   *
   * @param string $mimeType
   */
  public function setMimeType($mimeType)
  {
    $this->mimeType = $mimeType;
  }
  /**
   * @return string
   */
  public function getMimeType()
  {
    return $this->mimeType;
  }
  /**
   * Optional. Sizes the icon is available in, each `WIDTHxHEIGHT` in pixels
   * (for example `48x48`) or `any` for scalable formats such as
   * `image/svg+xml`.
   *
   * @param string[] $sizes
   */
  public function setSizes($sizes)
  {
    $this->sizes = $sizes;
  }
  /**
   * @return string[]
   */
  public function getSizes()
  {
    return $this->sizes;
  }
  /**
   * Optional. Theme the icon is designed for.
   *
   * Accepted values: THEME_UNSPECIFIED, LIGHT, DARK
   *
   * @param self::THEME_* $theme
   */
  public function setTheme($theme)
  {
    $this->theme = $theme;
  }
  /**
   * @return self::THEME_*
   */
  public function getTheme()
  {
    return $this->theme;
  }
  /**
   * Required. URI of the icon. Must use the `https` (with a host) or `data`
   * scheme, at most 50,000 bytes.
   *
   * @param string $uri
   */
  public function setUri($uri)
  {
    $this->uri = $uri;
  }
  /**
   * @return string
   */
  public function getUri()
  {
    return $this->uri;
  }
}

// Adding a class alias for backwards compatibility with the previous class name.
class_alias(GoogleCloudApihubV1McpIcon::class, 'Google_Service_APIhub_GoogleCloudApihubV1McpIcon');
