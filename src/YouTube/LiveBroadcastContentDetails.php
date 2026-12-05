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

class LiveBroadcastContentDetails extends \Google\Model
{
  public const CLOSED_CAPTIONS_TYPE_closedCaptionsTypeUnspecified = 'closedCaptionsTypeUnspecified';
  public const CLOSED_CAPTIONS_TYPE_closedCaptionsDisabled = 'closedCaptionsDisabled';
  public const CLOSED_CAPTIONS_TYPE_closedCaptionsHttpPost = 'closedCaptionsHttpPost';
  public const CLOSED_CAPTIONS_TYPE_closedCaptionsEmbedded = 'closedCaptionsEmbedded';
  public const LATENCY_PREFERENCE_latencyPreferenceUnspecified = 'latencyPreferenceUnspecified';
  /**
   * Best for highest-quality viewer playback and higher resolutions.
   */
  public const LATENCY_PREFERENCE_normal = 'normal';
  /**
   * Best for near real-time interaction with minimal playback buffering.
   */
  public const LATENCY_PREFERENCE_low = 'low';
  /**
   * Best for real-time interaction. Doesn't support closed captions, broadcast
   * delay, or resolutions above 1080p.
   */
  public const LATENCY_PREFERENCE_ultraLow = 'ultraLow';
  public const PROJECTION_projectionUnspecified = 'projectionUnspecified';
  public const PROJECTION_rectangular = 'rectangular';
  public const PROJECTION_value_360 = '360';
  public const PROJECTION_mesh = 'mesh';
  public const STEREO_LAYOUT_stereoLayoutUnspecified = 'stereoLayoutUnspecified';
  public const STEREO_LAYOUT_mono = 'mono';
  public const STEREO_LAYOUT_leftRight = 'leftRight';
  public const STEREO_LAYOUT_topBottom = 'topBottom';
  protected $availabilityConfigType = AvailabilityConfig::class;
  protected $availabilityConfigDataType = '';
  /**
   * Output only. The unique ID of the [live stream](https://developers.google.c
   * om/youtube/data/reference/rest/v3/liveStreams) bound to the broadcast.
   *
   * @var string
   */
  public $boundStreamId;
  /**
   * The date and time that the live stream referenced by boundStreamId was last
   * updated.
   *
   * @var string
   */
  public $boundStreamLastUpdateTimeMs;
  /**
   * Configures closed captioning for the broadcast. Valid values are
   * `closedCaptionsDisabled` (the default; disables closed captions),
   * `closedCaptionsHttpPost` (send captions using HTTP POST to the ingestion
   * URL returned on the bound [`liveStream`](https://developers.google.com/yout
   * ube/data/reference/rest/v3/liveStreams#LiveStream.FIELDS.content_details)
   * resource), and `closedCaptionsEmbedded` (captions encoded in the video
   * using EIA-608 or CEA-708). This property is unsupported with `ultraLow`
   * latency and can't be modified once `testing` or `live` starts. Omitting
   * both `closedCaptionsType` and `enableClosedCaptions` in
   * `liveBroadcasts.update` when `part` includes `contentDetails` disables
   * captions before testing; once `testing` or `live` starts, omitting them
   * fails if captions are enabled on the broadcast and succeeds if captions are
   * already disabled.
   *
   * @var string
   */
  public $closedCaptionsType;
  /**
   * Whether the broadcast starts automatically when you begin streaming video
   * to the bound live stream, transitioning directly to `live` without calling
   * `liveBroadcasts.transition`. The default value is `false`. This property
   * can be modified only before `testing` or `live` starts and while the bound
   * ingestion is inactive. This setting can be used only for events.
   *
   * @var bool
   */
  public $enableAutoStart;
  /**
   * Whether the broadcast stops automatically about one minute after you stop
   * streaming video to the bound live stream. The default value is `false`.
   * This setting can be used only for events.
   *
   * @var bool
   */
  public $enableAutoStop;
  /**
   * Deprecated: Use `closedCaptionsType` instead. Whether HTTP POST closed
   * captioning is enabled for this broadcast (`false` corresponds to
   * `closedCaptionsDisabled`, and `true` corresponds to
   * `closedCaptionsHttpPost`). When enabled, the captions ingestion URL is
   * returned on the bound [`liveStream`](https://developers.google.com/youtube/
   * data/reference/rest/v3/liveStreams#LiveStream.FIELDS.content_details)
   * resource. Setting this to `true` is mutually exclusive with setting
   * `closedCaptionsType` to `closedCaptionsEmbedded`. Omitting both closed-
   * caption properties in `liveBroadcasts.update` when `part` includes
   * `contentDetails` disables captions before testing; once `testing` or `live`
   * starts, omitting them fails if captions are enabled on the broadcast and
   * succeeds if captions are already disabled.
   *
   * @deprecated
   * @var bool
   */
  public $enableClosedCaptions;
  /**
   * Whether YouTube enables content encryption for the broadcast. Accepted in
   * `liveBroadcasts.insert` and returned in responses; ignored in
   * `liveBroadcasts.update`.
   *
   * @var bool
   */
  public $enableContentEncryption;
  /**
   * Whether viewers can access DVR controls (pausing, rewinding, or fast
   * forwarding) while watching the video. The default value is `true`. Set both
   * `enableDvr` and `recordFromStart` to `true` to make playback available
   * immediately after the broadcast ends. Omitting this property in
   * `liveBroadcasts.update` preserves its existing value, and it can be updated
   * while the broadcast is live.
   *
   * @var bool
   */
  public $enableDvr;
  /**
   * Whether the broadcast video can play in an embedded player. If you also
   * record the video (using `recordFromStart`), this setting applies to the
   * recorded video. The default value is `true`. Omitting this property in
   * `liveBroadcasts.update` preserves its existing value. Enabling embedding
   * requires live embedding eligibility for the video.
   *
   * @var bool
   */
  public $enableEmbed;
  /**
   * Deprecated: Use `latencyPreference` instead. Whether low latency is enabled
   * for this broadcast. Incompatible with a nonzero `broadcastStreamDelayMs`.
   * If both `enableLowLatency` and `latencyPreference` are set, they must match
   * (`false` matches `normal`, `true` matches `low`, and `ultraLow` requires
   * omitting `enableLowLatency`). Can't be modified once `testing` or `live`
   * starts.
   *
   * @deprecated
   * @var bool
   */
  public $enableLowLatency;
  /**
   * The broadcast latency mode. Valid values are `normal` (best for highest-
   * quality viewer playback and higher resolutions), `low` (near real-time
   * interaction with minimal buffering; doesn't support a nonzero
   * `broadcastStreamDelayMs`), and `ultraLow` (real-time interaction; doesn't
   * support closed captions, a nonzero `broadcastStreamDelayMs`, or resolutions
   * above 1080p such as 1440p and 4K). If both `latencyPreference` and the
   * deprecated `enableLowLatency` property are set, they must match (`normal`
   * matches `false`, `low` matches `true`, and `ultraLow` requires omitting
   * `enableLowLatency`). Can't be modified once `testing` or `live` starts.
   *
   * @var string
   */
  public $latencyPreference;
  /**
   * The projection mesh when `projection` is `mesh`. Required if and only if
   * `projection` is `mesh` when creating a broadcast, and can't be modified
   * once `testing` or `live` starts. The value must be a UTF-8 string
   * containing the base64-encoded 3D mesh data following the [Spherical Video
   * V2 RFC specification](https://github.com/google/spatial-
   * media/blob/master/docs/spherical-video-v2-rfc.md) for an `mshp` box,
   * excluding the box size and type but including the following four reserved
   * zero bytes for the version and flags.
   *
   * @var string
   */
  public $mesh;
  protected $monitorStreamType = MonitorStreamInfo::class;
  protected $monitorStreamDataType = '';
  /**
   * The projection format of this broadcast. Valid values are `rectangular`
   * (the default), `360`, and `mesh`. Can't be modified once `testing` or
   * `live` starts. When updating `contentDetails` on a `360` broadcast after
   * testing starts, continue to include `projection: "360"`.
   *
   * @var string
   */
  public $projection;
  /**
   * Whether YouTube automatically starts recording when the event goes live.
   * The default value is `true`. Setting this property to `false` requires
   * permission to modify recording settings (`403 forbidden` otherwise), and it
   * can't be modified once the broadcast is `live`. Set both `recordFromStart`
   * and `enableDvr` to `true` to make recorded playback available immediately
   * after the broadcast ends; if `recordFromStart` is `true` and `enableDvr` is
   * `false`, recorded playback can take up to one day to become available.
   *
   * @var bool
   */
  public $recordFromStart;
  /**
   * This setting indicates whether the broadcast should automatically begin
   * with an [in-stream
   * slate](https://developers.google.com/youtube/data/live/getting-
   * started#Displaying_Slates) when you update the broadcast's status to live.
   * After updating the status, you then need to send a [`liveCuepoints.insert`]
   * (https://developers.google.com/youtube/data/live/reference/rest/v3/liveCuep
   * oints/insert) request that sets the cuepoint's eventState to end to remove
   * the in-stream slate and make your broadcast stream visible to viewers.
   *
   * @deprecated
   * @var bool
   */
  public $startWithSlate;
  /**
   * The 3D stereo layout of this broadcast. This defaults to mono.
   *
   * @var string
   */
  public $stereoLayout;

  /**
   * Optional. The broadcast's region availability or restriction configuration.
   * If unset, no region restriction is enforced. Setting this property requires
   * creator geo-restriction eligibility (`403 forbidden` otherwise).
   *
   * @param AvailabilityConfig $availabilityConfig
   */
  public function setAvailabilityConfig(AvailabilityConfig $availabilityConfig)
  {
    $this->availabilityConfig = $availabilityConfig;
  }
  /**
   * @return AvailabilityConfig
   */
  public function getAvailabilityConfig()
  {
    return $this->availabilityConfig;
  }
  /**
   * Output only. The unique ID of the [live stream](https://developers.google.c
   * om/youtube/data/reference/rest/v3/liveStreams) bound to the broadcast.
   *
   * @param string $boundStreamId
   */
  public function setBoundStreamId($boundStreamId)
  {
    $this->boundStreamId = $boundStreamId;
  }
  /**
   * @return string
   */
  public function getBoundStreamId()
  {
    return $this->boundStreamId;
  }
  /**
   * The date and time that the live stream referenced by boundStreamId was last
   * updated.
   *
   * @param string $boundStreamLastUpdateTimeMs
   */
  public function setBoundStreamLastUpdateTimeMs($boundStreamLastUpdateTimeMs)
  {
    $this->boundStreamLastUpdateTimeMs = $boundStreamLastUpdateTimeMs;
  }
  /**
   * @return string
   */
  public function getBoundStreamLastUpdateTimeMs()
  {
    return $this->boundStreamLastUpdateTimeMs;
  }
  /**
   * Configures closed captioning for the broadcast. Valid values are
   * `closedCaptionsDisabled` (the default; disables closed captions),
   * `closedCaptionsHttpPost` (send captions using HTTP POST to the ingestion
   * URL returned on the bound [`liveStream`](https://developers.google.com/yout
   * ube/data/reference/rest/v3/liveStreams#LiveStream.FIELDS.content_details)
   * resource), and `closedCaptionsEmbedded` (captions encoded in the video
   * using EIA-608 or CEA-708). This property is unsupported with `ultraLow`
   * latency and can't be modified once `testing` or `live` starts. Omitting
   * both `closedCaptionsType` and `enableClosedCaptions` in
   * `liveBroadcasts.update` when `part` includes `contentDetails` disables
   * captions before testing; once `testing` or `live` starts, omitting them
   * fails if captions are enabled on the broadcast and succeeds if captions are
   * already disabled.
   *
   * Accepted values: closedCaptionsTypeUnspecified, closedCaptionsDisabled,
   * closedCaptionsHttpPost, closedCaptionsEmbedded
   *
   * @param self::CLOSED_CAPTIONS_TYPE_* $closedCaptionsType
   */
  public function setClosedCaptionsType($closedCaptionsType)
  {
    $this->closedCaptionsType = $closedCaptionsType;
  }
  /**
   * @return self::CLOSED_CAPTIONS_TYPE_*
   */
  public function getClosedCaptionsType()
  {
    return $this->closedCaptionsType;
  }
  /**
   * Whether the broadcast starts automatically when you begin streaming video
   * to the bound live stream, transitioning directly to `live` without calling
   * `liveBroadcasts.transition`. The default value is `false`. This property
   * can be modified only before `testing` or `live` starts and while the bound
   * ingestion is inactive. This setting can be used only for events.
   *
   * @param bool $enableAutoStart
   */
  public function setEnableAutoStart($enableAutoStart)
  {
    $this->enableAutoStart = $enableAutoStart;
  }
  /**
   * @return bool
   */
  public function getEnableAutoStart()
  {
    return $this->enableAutoStart;
  }
  /**
   * Whether the broadcast stops automatically about one minute after you stop
   * streaming video to the bound live stream. The default value is `false`.
   * This setting can be used only for events.
   *
   * @param bool $enableAutoStop
   */
  public function setEnableAutoStop($enableAutoStop)
  {
    $this->enableAutoStop = $enableAutoStop;
  }
  /**
   * @return bool
   */
  public function getEnableAutoStop()
  {
    return $this->enableAutoStop;
  }
  /**
   * Deprecated: Use `closedCaptionsType` instead. Whether HTTP POST closed
   * captioning is enabled for this broadcast (`false` corresponds to
   * `closedCaptionsDisabled`, and `true` corresponds to
   * `closedCaptionsHttpPost`). When enabled, the captions ingestion URL is
   * returned on the bound [`liveStream`](https://developers.google.com/youtube/
   * data/reference/rest/v3/liveStreams#LiveStream.FIELDS.content_details)
   * resource. Setting this to `true` is mutually exclusive with setting
   * `closedCaptionsType` to `closedCaptionsEmbedded`. Omitting both closed-
   * caption properties in `liveBroadcasts.update` when `part` includes
   * `contentDetails` disables captions before testing; once `testing` or `live`
   * starts, omitting them fails if captions are enabled on the broadcast and
   * succeeds if captions are already disabled.
   *
   * @deprecated
   * @param bool $enableClosedCaptions
   */
  public function setEnableClosedCaptions($enableClosedCaptions)
  {
    $this->enableClosedCaptions = $enableClosedCaptions;
  }
  /**
   * @deprecated
   * @return bool
   */
  public function getEnableClosedCaptions()
  {
    return $this->enableClosedCaptions;
  }
  /**
   * Whether YouTube enables content encryption for the broadcast. Accepted in
   * `liveBroadcasts.insert` and returned in responses; ignored in
   * `liveBroadcasts.update`.
   *
   * @param bool $enableContentEncryption
   */
  public function setEnableContentEncryption($enableContentEncryption)
  {
    $this->enableContentEncryption = $enableContentEncryption;
  }
  /**
   * @return bool
   */
  public function getEnableContentEncryption()
  {
    return $this->enableContentEncryption;
  }
  /**
   * Whether viewers can access DVR controls (pausing, rewinding, or fast
   * forwarding) while watching the video. The default value is `true`. Set both
   * `enableDvr` and `recordFromStart` to `true` to make playback available
   * immediately after the broadcast ends. Omitting this property in
   * `liveBroadcasts.update` preserves its existing value, and it can be updated
   * while the broadcast is live.
   *
   * @param bool $enableDvr
   */
  public function setEnableDvr($enableDvr)
  {
    $this->enableDvr = $enableDvr;
  }
  /**
   * @return bool
   */
  public function getEnableDvr()
  {
    return $this->enableDvr;
  }
  /**
   * Whether the broadcast video can play in an embedded player. If you also
   * record the video (using `recordFromStart`), this setting applies to the
   * recorded video. The default value is `true`. Omitting this property in
   * `liveBroadcasts.update` preserves its existing value. Enabling embedding
   * requires live embedding eligibility for the video.
   *
   * @param bool $enableEmbed
   */
  public function setEnableEmbed($enableEmbed)
  {
    $this->enableEmbed = $enableEmbed;
  }
  /**
   * @return bool
   */
  public function getEnableEmbed()
  {
    return $this->enableEmbed;
  }
  /**
   * Deprecated: Use `latencyPreference` instead. Whether low latency is enabled
   * for this broadcast. Incompatible with a nonzero `broadcastStreamDelayMs`.
   * If both `enableLowLatency` and `latencyPreference` are set, they must match
   * (`false` matches `normal`, `true` matches `low`, and `ultraLow` requires
   * omitting `enableLowLatency`). Can't be modified once `testing` or `live`
   * starts.
   *
   * @deprecated
   * @param bool $enableLowLatency
   */
  public function setEnableLowLatency($enableLowLatency)
  {
    $this->enableLowLatency = $enableLowLatency;
  }
  /**
   * @deprecated
   * @return bool
   */
  public function getEnableLowLatency()
  {
    return $this->enableLowLatency;
  }
  /**
   * The broadcast latency mode. Valid values are `normal` (best for highest-
   * quality viewer playback and higher resolutions), `low` (near real-time
   * interaction with minimal buffering; doesn't support a nonzero
   * `broadcastStreamDelayMs`), and `ultraLow` (real-time interaction; doesn't
   * support closed captions, a nonzero `broadcastStreamDelayMs`, or resolutions
   * above 1080p such as 1440p and 4K). If both `latencyPreference` and the
   * deprecated `enableLowLatency` property are set, they must match (`normal`
   * matches `false`, `low` matches `true`, and `ultraLow` requires omitting
   * `enableLowLatency`). Can't be modified once `testing` or `live` starts.
   *
   * Accepted values: latencyPreferenceUnspecified, normal, low, ultraLow
   *
   * @param self::LATENCY_PREFERENCE_* $latencyPreference
   */
  public function setLatencyPreference($latencyPreference)
  {
    $this->latencyPreference = $latencyPreference;
  }
  /**
   * @return self::LATENCY_PREFERENCE_*
   */
  public function getLatencyPreference()
  {
    return $this->latencyPreference;
  }
  /**
   * The projection mesh when `projection` is `mesh`. Required if and only if
   * `projection` is `mesh` when creating a broadcast, and can't be modified
   * once `testing` or `live` starts. The value must be a UTF-8 string
   * containing the base64-encoded 3D mesh data following the [Spherical Video
   * V2 RFC specification](https://github.com/google/spatial-
   * media/blob/master/docs/spherical-video-v2-rfc.md) for an `mshp` box,
   * excluding the box size and type but including the following four reserved
   * zero bytes for the version and flags.
   *
   * @param string $mesh
   */
  public function setMesh($mesh)
  {
    $this->mesh = $mesh;
  }
  /**
   * @return string
   */
  public function getMesh()
  {
    return $this->mesh;
  }
  /**
   * The `monitorStream` object contains information about the monitor stream,
   * which the broadcaster can use to review the event content before the
   * broadcast stream is shown publicly.
   *
   * @param MonitorStreamInfo $monitorStream
   */
  public function setMonitorStream(MonitorStreamInfo $monitorStream)
  {
    $this->monitorStream = $monitorStream;
  }
  /**
   * @return MonitorStreamInfo
   */
  public function getMonitorStream()
  {
    return $this->monitorStream;
  }
  /**
   * The projection format of this broadcast. Valid values are `rectangular`
   * (the default), `360`, and `mesh`. Can't be modified once `testing` or
   * `live` starts. When updating `contentDetails` on a `360` broadcast after
   * testing starts, continue to include `projection: "360"`.
   *
   * Accepted values: projectionUnspecified, rectangular, 360, mesh
   *
   * @param self::PROJECTION_* $projection
   */
  public function setProjection($projection)
  {
    $this->projection = $projection;
  }
  /**
   * @return self::PROJECTION_*
   */
  public function getProjection()
  {
    return $this->projection;
  }
  /**
   * Whether YouTube automatically starts recording when the event goes live.
   * The default value is `true`. Setting this property to `false` requires
   * permission to modify recording settings (`403 forbidden` otherwise), and it
   * can't be modified once the broadcast is `live`. Set both `recordFromStart`
   * and `enableDvr` to `true` to make recorded playback available immediately
   * after the broadcast ends; if `recordFromStart` is `true` and `enableDvr` is
   * `false`, recorded playback can take up to one day to become available.
   *
   * @param bool $recordFromStart
   */
  public function setRecordFromStart($recordFromStart)
  {
    $this->recordFromStart = $recordFromStart;
  }
  /**
   * @return bool
   */
  public function getRecordFromStart()
  {
    return $this->recordFromStart;
  }
  /**
   * This setting indicates whether the broadcast should automatically begin
   * with an [in-stream
   * slate](https://developers.google.com/youtube/data/live/getting-
   * started#Displaying_Slates) when you update the broadcast's status to live.
   * After updating the status, you then need to send a [`liveCuepoints.insert`]
   * (https://developers.google.com/youtube/data/live/reference/rest/v3/liveCuep
   * oints/insert) request that sets the cuepoint's eventState to end to remove
   * the in-stream slate and make your broadcast stream visible to viewers.
   *
   * @deprecated
   * @param bool $startWithSlate
   */
  public function setStartWithSlate($startWithSlate)
  {
    $this->startWithSlate = $startWithSlate;
  }
  /**
   * @deprecated
   * @return bool
   */
  public function getStartWithSlate()
  {
    return $this->startWithSlate;
  }
  /**
   * The 3D stereo layout of this broadcast. This defaults to mono.
   *
   * Accepted values: stereoLayoutUnspecified, mono, leftRight, topBottom
   *
   * @param self::STEREO_LAYOUT_* $stereoLayout
   */
  public function setStereoLayout($stereoLayout)
  {
    $this->stereoLayout = $stereoLayout;
  }
  /**
   * @return self::STEREO_LAYOUT_*
   */
  public function getStereoLayout()
  {
    return $this->stereoLayout;
  }
}

// Adding a class alias for backwards compatibility with the previous class name.
class_alias(LiveBroadcastContentDetails::class, 'Google_Service_YouTube_LiveBroadcastContentDetails');
