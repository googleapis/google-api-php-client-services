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

class SuperStickerMetadata extends \Google\Model
{
  /**
   * Internationalized alt text that describes the sticker image and any
   * animation associated with it. The `altTextLanguage` field identifies the
   * language of this text. Set the `hl` request parameter to retrieve the text
   * in a specific language.
   *
   * @var string
   */
  public $altText;
  /**
   * Specifies the localization language in which `altText` is returned. The
   * value is derived from the `hl` request parameter.
   *
   * @var string
   */
  public $altTextLanguage;
  /**
   * Unique identifier of the Super Sticker. This is a shorter form of `altText`
   * that includes the pack name and a recognizable characteristic of the
   * sticker. The sticker image is displayed in YouTube live chat, and the image
   * URL isn't available through the API. For reference, see the [Super Sticker
   * ID to URL mapping CSV](https://youtube.googleapis.com/super_stickers/sticke
   * r_ids_to_urls.csv).
   *
   * @var string
   */
  public $stickerId;

  /**
   * Internationalized alt text that describes the sticker image and any
   * animation associated with it. The `altTextLanguage` field identifies the
   * language of this text. Set the `hl` request parameter to retrieve the text
   * in a specific language.
   *
   * @param string $altText
   */
  public function setAltText($altText)
  {
    $this->altText = $altText;
  }
  /**
   * @return string
   */
  public function getAltText()
  {
    return $this->altText;
  }
  /**
   * Specifies the localization language in which `altText` is returned. The
   * value is derived from the `hl` request parameter.
   *
   * @param string $altTextLanguage
   */
  public function setAltTextLanguage($altTextLanguage)
  {
    $this->altTextLanguage = $altTextLanguage;
  }
  /**
   * @return string
   */
  public function getAltTextLanguage()
  {
    return $this->altTextLanguage;
  }
  /**
   * Unique identifier of the Super Sticker. This is a shorter form of `altText`
   * that includes the pack name and a recognizable characteristic of the
   * sticker. The sticker image is displayed in YouTube live chat, and the image
   * URL isn't available through the API. For reference, see the [Super Sticker
   * ID to URL mapping CSV](https://youtube.googleapis.com/super_stickers/sticke
   * r_ids_to_urls.csv).
   *
   * @param string $stickerId
   */
  public function setStickerId($stickerId)
  {
    $this->stickerId = $stickerId;
  }
  /**
   * @return string
   */
  public function getStickerId()
  {
    return $this->stickerId;
  }
}

// Adding a class alias for backwards compatibility with the previous class name.
class_alias(SuperStickerMetadata::class, 'Google_Service_YouTube_SuperStickerMetadata');
