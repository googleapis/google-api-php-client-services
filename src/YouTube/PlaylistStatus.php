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

class PlaylistStatus extends \Google\Model
{
  public const PODCAST_STATUS_enabled = 'enabled';
  public const PODCAST_STATUS_disabled = 'disabled';
  public const PRIVACY_STATUS_public = 'public';
  public const PRIVACY_STATUS_unlisted = 'unlisted';
  public const PRIVACY_STATUS_private = 'private';
  /**
   * The playlist's podcast status. When set to `enabled`, the playlist is
   * marked as a podcast show. This property is writable only in [`playlists.upd
   * ate`](https://developers.google.com/youtube/data/reference/rest/v3/playlist
   * s/update) requests. Before setting `podcastStatus` to `enabled`, the
   * playlist must have a square [playlist image](https://developers.google.com/
   * youtube/data/reference/rest/v3/playlistImages/insert) (aspect ratio within
   * 5% of 1:1), or the API returns `400 failedPrecondition`.
   *
   * @var string
   */
  public $podcastStatus;
  /**
   * The playlist's privacy status. Defaults to `private` when omitted in a
   * `playlists.insert` request.
   *
   * @var string
   */
  public $privacyStatus;

  /**
   * The playlist's podcast status. When set to `enabled`, the playlist is
   * marked as a podcast show. This property is writable only in [`playlists.upd
   * ate`](https://developers.google.com/youtube/data/reference/rest/v3/playlist
   * s/update) requests. Before setting `podcastStatus` to `enabled`, the
   * playlist must have a square [playlist image](https://developers.google.com/
   * youtube/data/reference/rest/v3/playlistImages/insert) (aspect ratio within
   * 5% of 1:1), or the API returns `400 failedPrecondition`.
   *
   * Accepted values: enabled, disabled
   *
   * @param self::PODCAST_STATUS_* $podcastStatus
   */
  public function setPodcastStatus($podcastStatus)
  {
    $this->podcastStatus = $podcastStatus;
  }
  /**
   * @return self::PODCAST_STATUS_*
   */
  public function getPodcastStatus()
  {
    return $this->podcastStatus;
  }
  /**
   * The playlist's privacy status. Defaults to `private` when omitted in a
   * `playlists.insert` request.
   *
   * Accepted values: public, unlisted, private
   *
   * @param self::PRIVACY_STATUS_* $privacyStatus
   */
  public function setPrivacyStatus($privacyStatus)
  {
    $this->privacyStatus = $privacyStatus;
  }
  /**
   * @return self::PRIVACY_STATUS_*
   */
  public function getPrivacyStatus()
  {
    return $this->privacyStatus;
  }
}

// Adding a class alias for backwards compatibility with the previous class name.
class_alias(PlaylistStatus::class, 'Google_Service_YouTube_PlaylistStatus');
