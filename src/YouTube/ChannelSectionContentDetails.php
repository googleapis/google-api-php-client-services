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

class ChannelSectionContentDetails extends \Google\Collection
{
  protected $collection_key = 'playlists';
  /**
   * A list of 1 to 100 unique public channel IDs featured in a channel section.
   * Specify this property only when `snippet.type` is `multipleChannels`. The
   * API returns `channelsNotExpected` for `singlePlaylist` and
   * `multiplePlaylists` sections and ignores the property for other section
   * types.
   *
   * @var string[]
   */
  public $channels;
  /**
   * A list of one or more unique public playlist IDs featured in a channel
   * section. Specify this property only when `snippet.type` is `singlePlaylist`
   * or `multiplePlaylists`. The API returns `playlistsNotExpected` for
   * `multipleChannels` sections and ignores the property for other section
   * types. For `singlePlaylist`, specify exactly one playlist ID. For
   * `multiplePlaylists`, specify between 1 and 100 playlist IDs.
   *
   * @var string[]
   */
  public $playlists;

  /**
   * A list of 1 to 100 unique public channel IDs featured in a channel section.
   * Specify this property only when `snippet.type` is `multipleChannels`. The
   * API returns `channelsNotExpected` for `singlePlaylist` and
   * `multiplePlaylists` sections and ignores the property for other section
   * types.
   *
   * @param string[] $channels
   */
  public function setChannels($channels)
  {
    $this->channels = $channels;
  }
  /**
   * @return string[]
   */
  public function getChannels()
  {
    return $this->channels;
  }
  /**
   * A list of one or more unique public playlist IDs featured in a channel
   * section. Specify this property only when `snippet.type` is `singlePlaylist`
   * or `multiplePlaylists`. The API returns `playlistsNotExpected` for
   * `multipleChannels` sections and ignores the property for other section
   * types. For `singlePlaylist`, specify exactly one playlist ID. For
   * `multiplePlaylists`, specify between 1 and 100 playlist IDs.
   *
   * @param string[] $playlists
   */
  public function setPlaylists($playlists)
  {
    $this->playlists = $playlists;
  }
  /**
   * @return string[]
   */
  public function getPlaylists()
  {
    return $this->playlists;
  }
}

// Adding a class alias for backwards compatibility with the previous class name.
class_alias(ChannelSectionContentDetails::class, 'Google_Service_YouTube_ChannelSectionContentDetails');
