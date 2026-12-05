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

class LiveChatBanSnippet extends \Google\Model
{
  /**
   * An invalid ban type.
   */
  public const TYPE_liveChatBanTypeUnspecified = 'liveChatBanTypeUnspecified';
  /**
   * A permanent ban.
   */
  public const TYPE_permanent = 'permanent';
  /**
   * A temporary ban.
   */
  public const TYPE_temporary = 'temporary';
  /**
   * Optional. Input only. The duration of the ban, in seconds. Set a value for
   * this property only if the ban's type is `temporary`; the property is
   * ignored for `permanent` bans. Acceptable values are up to `86400` (24
   * hours). The default value is `300` (5 minutes).
   *
   * @var string
   */
  public $banDurationSeconds;
  protected $bannedUserDetailsType = ChannelProfileDetails::class;
  protected $bannedUserDetailsDataType = '';
  /**
   * Required. Input only. The live chat to which the ban applies. The live chat
   * ID associated with a broadcast is returned in the [`liveBroadcast`](https:/
   * /developers.google.com/youtube/data/reference/rest/v3/liveBroadcasts)
   * resource's `snippet.liveChatId` property.
   *
   * @var string
   */
  public $liveChatId;
  /**
   * Required. The type of ban.
   *
   * @var string
   */
  public $type;

  /**
   * Optional. Input only. The duration of the ban, in seconds. Set a value for
   * this property only if the ban's type is `temporary`; the property is
   * ignored for `permanent` bans. Acceptable values are up to `86400` (24
   * hours). The default value is `300` (5 minutes).
   *
   * @param string $banDurationSeconds
   */
  public function setBanDurationSeconds($banDurationSeconds)
  {
    $this->banDurationSeconds = $banDurationSeconds;
  }
  /**
   * @return string
   */
  public function getBanDurationSeconds()
  {
    return $this->banDurationSeconds;
  }
  /**
   * Required. Identifies the banned user. In `liveChatBans.insert` requests,
   * set only `channelId`; the API populates `channelUrl`, `displayName`, and
   * `profileImageUrl` in the response.
   *
   * @param ChannelProfileDetails $bannedUserDetails
   */
  public function setBannedUserDetails(ChannelProfileDetails $bannedUserDetails)
  {
    $this->bannedUserDetails = $bannedUserDetails;
  }
  /**
   * @return ChannelProfileDetails
   */
  public function getBannedUserDetails()
  {
    return $this->bannedUserDetails;
  }
  /**
   * Required. Input only. The live chat to which the ban applies. The live chat
   * ID associated with a broadcast is returned in the [`liveBroadcast`](https:/
   * /developers.google.com/youtube/data/reference/rest/v3/liveBroadcasts)
   * resource's `snippet.liveChatId` property.
   *
   * @param string $liveChatId
   */
  public function setLiveChatId($liveChatId)
  {
    $this->liveChatId = $liveChatId;
  }
  /**
   * @return string
   */
  public function getLiveChatId()
  {
    return $this->liveChatId;
  }
  /**
   * Required. The type of ban.
   *
   * Accepted values: liveChatBanTypeUnspecified, permanent, temporary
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
}

// Adding a class alias for backwards compatibility with the previous class name.
class_alias(LiveChatBanSnippet::class, 'Google_Service_YouTube_LiveChatBanSnippet');
