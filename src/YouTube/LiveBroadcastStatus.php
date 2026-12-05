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

class LiveBroadcastStatus extends \Google\Model
{
  /**
   * No value or the value is unknown.
   */
  public const LIFE_CYCLE_STATUS_lifeCycleStatusUnspecified = 'lifeCycleStatusUnspecified';
  /**
   * Incomplete settings, but otherwise valid.
   */
  public const LIFE_CYCLE_STATUS_created = 'created';
  /**
   * Complete settings, ready to broadcast.
   */
  public const LIFE_CYCLE_STATUS_ready = 'ready';
  /**
   * The broadcast is visible only to the partner.
   */
  public const LIFE_CYCLE_STATUS_testing = 'testing';
  /**
   * The broadcast is visible to its audience.
   */
  public const LIFE_CYCLE_STATUS_live = 'live';
  /**
   * The broadcast is finished.
   */
  public const LIFE_CYCLE_STATUS_complete = 'complete';
  /**
   * This broadcast was removed by admin action.
   */
  public const LIFE_CYCLE_STATUS_revoked = 'revoked';
  /**
   * A state change to testing has been requested.
   */
  public const LIFE_CYCLE_STATUS_testStarting = 'testStarting';
  /**
   * A state change to live has been requested.
   */
  public const LIFE_CYCLE_STATUS_liveStarting = 'liveStarting';
  public const LIVE_BROADCAST_PRIORITY_liveBroadcastPriorityUnspecified = 'liveBroadcastPriorityUnspecified';
  /**
   * Low priority broadcast: for low view count HoAs or other low priority
   * broadcasts.
   */
  public const LIVE_BROADCAST_PRIORITY_low = 'low';
  /**
   * Normal priority broadcast: for regular HoAs and broadcasts.
   */
  public const LIVE_BROADCAST_PRIORITY_normal = 'normal';
  /**
   * High priority broadcast: for high profile HoAs, like PixelCorp ones.
   */
  public const LIVE_BROADCAST_PRIORITY_high = 'high';
  public const PRIVACY_STATUS_public = 'public';
  public const PRIVACY_STATUS_unlisted = 'unlisted';
  public const PRIVACY_STATUS_private = 'private';
  /**
   * No value or the value is unknown.
   */
  public const RECORDING_STATUS_liveBroadcastRecordingStatusUnspecified = 'liveBroadcastRecordingStatusUnspecified';
  /**
   * The recording has not yet started.
   */
  public const RECORDING_STATUS_notRecording = 'notRecording';
  /**
   * The recording is active.
   */
  public const RECORDING_STATUS_recording = 'recording';
  /**
   * The recording is complete and can't restart.
   */
  public const RECORDING_STATUS_recorded = 'recorded';
  /**
   * Output only. The broadcast's status, updated using the [`liveBroadcasts.tra
   * nsition`](https://developers.google.com/youtube/data/reference/rest/v3/live
   * Broadcasts/transition) method. Valid values are `complete` (the broadcast
   * is finished), `created` (incomplete settings, but otherwise valid), `live`
   * (the broadcast is visible to its audience), `liveStarting` (moving into the
   * `live` state), `ready` (complete settings, ready to start), `revoked`
   * (removed by admin action), `testStarting` (moving into the `testing`
   * state), and `testing` (visible only to the partner).
   *
   * @var string
   */
  public $lifeCycleStatus;
  /**
   * Priority of the live broadcast event (internal state).
   *
   * @var string
   */
  public $liveBroadcastPriority;
  /**
   * Whether YouTube designates the broadcast as made for kids. This field is
   * read-only; setting it in `liveBroadcasts.insert` or changing it in
   * `liveBroadcasts.update` returns an error.
   *
   * @var bool
   */
  public $madeForKids;
  /**
   * The broadcast's privacy status. Each broadcast represents one YouTube
   * video, so privacy settings match those supported for videos. You can set
   * this field by modifying the broadcast resource or by setting the [`privacyS
   * tatus`](https://developers.google.com/youtube/data/reference/rest/v3/videos
   * #Video.FIELDS.status) field of the corresponding video resource. Valid
   * values are `private`, `public`, and `unlisted`.
   *
   * @var string
   */
  public $privacyStatus;
  /**
   * Output only. The broadcast's recording status. Valid values are
   * `notRecording` (the recording has not started), `recorded` (the recording
   * is complete and can't restart), and `recording` (the recording is active).
   *
   * @var string
   */
  public $recordingStatus;
  /**
   * Whether the creator declares the broadcast to be made for kids. You can set
   * this value only when creating a broadcast with `liveBroadcasts.insert`; it
   * can't be modified in `liveBroadcasts.update`. In `liveBroadcasts.list`
   * responses, this property is returned only when the request is authorized by
   * the channel owner.
   *
   * @var bool
   */
  public $selfDeclaredMadeForKids;

  /**
   * Output only. The broadcast's status, updated using the [`liveBroadcasts.tra
   * nsition`](https://developers.google.com/youtube/data/reference/rest/v3/live
   * Broadcasts/transition) method. Valid values are `complete` (the broadcast
   * is finished), `created` (incomplete settings, but otherwise valid), `live`
   * (the broadcast is visible to its audience), `liveStarting` (moving into the
   * `live` state), `ready` (complete settings, ready to start), `revoked`
   * (removed by admin action), `testStarting` (moving into the `testing`
   * state), and `testing` (visible only to the partner).
   *
   * Accepted values: lifeCycleStatusUnspecified, created, ready, testing, live,
   * complete, revoked, testStarting, liveStarting
   *
   * @param self::LIFE_CYCLE_STATUS_* $lifeCycleStatus
   */
  public function setLifeCycleStatus($lifeCycleStatus)
  {
    $this->lifeCycleStatus = $lifeCycleStatus;
  }
  /**
   * @return self::LIFE_CYCLE_STATUS_*
   */
  public function getLifeCycleStatus()
  {
    return $this->lifeCycleStatus;
  }
  /**
   * Priority of the live broadcast event (internal state).
   *
   * Accepted values: liveBroadcastPriorityUnspecified, low, normal, high
   *
   * @param self::LIVE_BROADCAST_PRIORITY_* $liveBroadcastPriority
   */
  public function setLiveBroadcastPriority($liveBroadcastPriority)
  {
    $this->liveBroadcastPriority = $liveBroadcastPriority;
  }
  /**
   * @return self::LIVE_BROADCAST_PRIORITY_*
   */
  public function getLiveBroadcastPriority()
  {
    return $this->liveBroadcastPriority;
  }
  /**
   * Whether YouTube designates the broadcast as made for kids. This field is
   * read-only; setting it in `liveBroadcasts.insert` or changing it in
   * `liveBroadcasts.update` returns an error.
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
   * The broadcast's privacy status. Each broadcast represents one YouTube
   * video, so privacy settings match those supported for videos. You can set
   * this field by modifying the broadcast resource or by setting the [`privacyS
   * tatus`](https://developers.google.com/youtube/data/reference/rest/v3/videos
   * #Video.FIELDS.status) field of the corresponding video resource. Valid
   * values are `private`, `public`, and `unlisted`.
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
   * Output only. The broadcast's recording status. Valid values are
   * `notRecording` (the recording has not started), `recorded` (the recording
   * is complete and can't restart), and `recording` (the recording is active).
   *
   * Accepted values: liveBroadcastRecordingStatusUnspecified, notRecording,
   * recording, recorded
   *
   * @param self::RECORDING_STATUS_* $recordingStatus
   */
  public function setRecordingStatus($recordingStatus)
  {
    $this->recordingStatus = $recordingStatus;
  }
  /**
   * @return self::RECORDING_STATUS_*
   */
  public function getRecordingStatus()
  {
    return $this->recordingStatus;
  }
  /**
   * Whether the creator declares the broadcast to be made for kids. You can set
   * this value only when creating a broadcast with `liveBroadcasts.insert`; it
   * can't be modified in `liveBroadcasts.update`. In `liveBroadcasts.list`
   * responses, this property is returned only when the request is authorized by
   * the channel owner.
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
class_alias(LiveBroadcastStatus::class, 'Google_Service_YouTube_LiveBroadcastStatus');
