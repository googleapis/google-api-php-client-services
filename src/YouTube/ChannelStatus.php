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

class ChannelStatus extends \Google\Model
{
  /**
   * The long upload status isn't available or the request isn't authorized by
   * the channel owner.
   */
  public const LONG_UPLOADS_STATUS_longUploadsUnspecified = 'longUploadsUnspecified';
  /**
   * The channel can upload videos longer than 15 minutes.
   */
  public const LONG_UPLOADS_STATUS_allowed = 'allowed';
  /**
   * The channel can upload videos longer than 15 minutes after the owner
   * verifies their account at https://www.youtube.com/verify.
   */
  public const LONG_UPLOADS_STATUS_eligible = 'eligible';
  /**
   * The channel isn't eligible to upload videos longer than 15 minutes and
   * can't unlock the feature through account verification.
   */
  public const LONG_UPLOADS_STATUS_disallowed = 'disallowed';
  public const PRIVACY_STATUS_public = 'public';
  public const PRIVACY_STATUS_unlisted = 'unlisted';
  public const PRIVACY_STATUS_private = 'private';
  /**
   * @var bool
   */
  public $isChannelMonetizationEnabled;
  /**
   * Indicates whether the user is linked to a YouTube channel identity. For
   * existing channels, this property is always `true`.
   *
   * @var bool
   */
  public $isLinked;
  /**
   * The long uploads status of this channel, indicating whether it can upload
   * videos longer than 15 minutes. An `allowed` channel can upload longer
   * videos. An `eligible` channel can upload longer videos after the owner
   * verifies their account at
   * [youtube.com/verify](https://www.youtube.com/verify). A `disallowed`
   * channel isn't eligible to upload longer videos and can't unlock the feature
   * through account verification (for example, due to account eligibility
   * restrictions or a copyright or [Community
   * Guidelines](https://www.youtube.com/t/community_guidelines) strike).
   * Requests not authorized by the channel owner always return
   * `longUploadsUnspecified`. See the [YouTube Help
   * Center](https://support.google.com/youtube/answer/71673) for details.
   *
   * @var string
   */
  public $longUploadsStatus;
  /**
   * Indicates whether the channel is designated as child-directed, and contains
   * the channel's "made for kids" status as determined by the creator's setting
   * (`selfDeclaredMadeForKids`) or YouTube's determination. See the [YouTube
   * Help Center](https://support.google.com/youtube/answer/9527654) for
   * details. This property is read-only.
   *
   * @var bool
   */
  public $madeForKids;
  /**
   * Privacy status of the channel. Although the shared enum includes
   * `unlisted`, channels only use `public` and `private`. Private channels are
   * returned only to the channel owner or authorized delegates.
   *
   * @var string
   */
  public $privacyStatus;
  /**
   * In a `channels.list` response, this property indicates whether the channel
   * owner designated the channel as child-directed. In a [`channels.update`](ht
   * tps://developers.google.com/youtube/data/reference/rest/v3/channels/update)
   * request, set this property to designate the channel as "made for kids"
   * (`true`) or not (`false`). This property is writable and is returned only
   * to an authorized owner of the channel.
   *
   * @var bool
   */
  public $selfDeclaredMadeForKids;

  /**
   * @param bool $isChannelMonetizationEnabled
   */
  public function setIsChannelMonetizationEnabled($isChannelMonetizationEnabled)
  {
    $this->isChannelMonetizationEnabled = $isChannelMonetizationEnabled;
  }
  /**
   * @return bool
   */
  public function getIsChannelMonetizationEnabled()
  {
    return $this->isChannelMonetizationEnabled;
  }
  /**
   * Indicates whether the user is linked to a YouTube channel identity. For
   * existing channels, this property is always `true`.
   *
   * @param bool $isLinked
   */
  public function setIsLinked($isLinked)
  {
    $this->isLinked = $isLinked;
  }
  /**
   * @return bool
   */
  public function getIsLinked()
  {
    return $this->isLinked;
  }
  /**
   * The long uploads status of this channel, indicating whether it can upload
   * videos longer than 15 minutes. An `allowed` channel can upload longer
   * videos. An `eligible` channel can upload longer videos after the owner
   * verifies their account at
   * [youtube.com/verify](https://www.youtube.com/verify). A `disallowed`
   * channel isn't eligible to upload longer videos and can't unlock the feature
   * through account verification (for example, due to account eligibility
   * restrictions or a copyright or [Community
   * Guidelines](https://www.youtube.com/t/community_guidelines) strike).
   * Requests not authorized by the channel owner always return
   * `longUploadsUnspecified`. See the [YouTube Help
   * Center](https://support.google.com/youtube/answer/71673) for details.
   *
   * Accepted values: longUploadsUnspecified, allowed, eligible, disallowed
   *
   * @param self::LONG_UPLOADS_STATUS_* $longUploadsStatus
   */
  public function setLongUploadsStatus($longUploadsStatus)
  {
    $this->longUploadsStatus = $longUploadsStatus;
  }
  /**
   * @return self::LONG_UPLOADS_STATUS_*
   */
  public function getLongUploadsStatus()
  {
    return $this->longUploadsStatus;
  }
  /**
   * Indicates whether the channel is designated as child-directed, and contains
   * the channel's "made for kids" status as determined by the creator's setting
   * (`selfDeclaredMadeForKids`) or YouTube's determination. See the [YouTube
   * Help Center](https://support.google.com/youtube/answer/9527654) for
   * details. This property is read-only.
   *
   * @param bool $madeForKids
   */
  public function setMadeForKids($madeForKids)
  {
    $this->madeForKids = $madeForKids;
  }
  /**
   * @return bool
   */
  public function getMadeForKids()
  {
    return $this->madeForKids;
  }
  /**
   * Privacy status of the channel. Although the shared enum includes
   * `unlisted`, channels only use `public` and `private`. Private channels are
   * returned only to the channel owner or authorized delegates.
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
  /**
   * In a `channels.list` response, this property indicates whether the channel
   * owner designated the channel as child-directed. In a [`channels.update`](ht
   * tps://developers.google.com/youtube/data/reference/rest/v3/channels/update)
   * request, set this property to designate the channel as "made for kids"
   * (`true`) or not (`false`). This property is writable and is returned only
   * to an authorized owner of the channel.
   *
   * @param bool $selfDeclaredMadeForKids
   */
  public function setSelfDeclaredMadeForKids($selfDeclaredMadeForKids)
  {
    $this->selfDeclaredMadeForKids = $selfDeclaredMadeForKids;
  }
  /**
   * @return bool
   */
  public function getSelfDeclaredMadeForKids()
  {
    return $this->selfDeclaredMadeForKids;
  }
}

// Adding a class alias for backwards compatibility with the previous class name.
class_alias(ChannelStatus::class, 'Google_Service_YouTube_ChannelStatus');
