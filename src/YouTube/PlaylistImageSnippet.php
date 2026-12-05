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

class PlaylistImageSnippet extends \Google\Model
{
  /**
   * The main custom thumbnail image for the playlist.
   */
  public const TYPE_hero = 'hero';
  /**
   * Read-only. The image height, in pixels. The server computes this value from
   * the uploaded image and rejects requests that specify it on insert or
   * update.
   *
   * @var int
   */
  public $height;
  /**
   * The ID of the playlist that this image is associated with.
   *
   * @var string
   */
  public $playlistId;
  /**
   * The image type. `hero` identifies the main custom thumbnail image for the
   * playlist.
   *
   * @var string
   */
  public $type;
  /**
   * Read-only. The image width, in pixels. The server computes this value from
   * the uploaded image and rejects requests that specify it on insert or
   * update.
   *
   * @var int
   */
  public $width;

  /**
   * Read-only. The image height, in pixels. The server computes this value from
   * the uploaded image and rejects requests that specify it on insert or
   * update.
   *
   * @param int $height
   */
  public function setHeight($height)
  {
    $this->height = $height;
  }
  /**
   * @return int
   */
  public function getHeight()
  {
    return $this->height;
  }
  /**
   * The ID of the playlist that this image is associated with.
   *
   * @param string $playlistId
   */
  public function setPlaylistId($playlistId)
  {
    $this->playlistId = $playlistId;
  }
  /**
   * @return string
   */
  public function getPlaylistId()
  {
    return $this->playlistId;
  }
  /**
   * The image type. `hero` identifies the main custom thumbnail image for the
   * playlist.
   *
   * Accepted values: hero
   *
   * @param self::TYPE_* $type
   */
  public function setType($type)
  {
    $this->type = $type;
  }
  /**
   * @return self::TYPE_*
   */
  public function getType()
  {
    return $this->type;
  }
  /**
   * Read-only. The image width, in pixels. The server computes this value from
   * the uploaded image and rejects requests that specify it on insert or
   * update.
   *
   * @param int $width
   */
  public function setWidth($width)
  {
    $this->width = $width;
  }
  /**
   * @return int
   */
  public function getWidth()
  {
    return $this->width;
  }
}

// Adding a class alias for backwards compatibility with the previous class name.
class_alias(PlaylistImageSnippet::class, 'Google_Service_YouTube_PlaylistImageSnippet');
