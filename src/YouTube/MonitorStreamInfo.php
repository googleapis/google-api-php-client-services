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

class MonitorStreamInfo extends \Google\Model
{
  /**
   * Length of the live broadcast delay in milliseconds when
   * `enableMonitorStream` is `true`. The default value is `0`. Nonzero delays
   * aren't supported with `low` or `ultraLow` latency. This property is
   * required in `liveBroadcasts.update` when `part` includes `contentDetails`
   * and `enableMonitorStream` is `true`.
   *
   * @var string
   */
  public $broadcastStreamDelayMs;
  /**
   * Output only. HTML code that embeds a player for the monitor stream,
   * populated when `enableMonitorStream` is `true`.
   *
   * @var string
   */
  public $embedHtml;
  /**
   * Whether the monitor stream is enabled for the broadcast. When `true` (the
   * default), YouTube streams event content to a special stream visible only to
   * the broadcaster so you can review the video before going live, and you must
   * change the broadcast status to `testing` before moving to `live`. Set this
   * to `true` to use `broadcastStreamDelayMs`. When `false`, you can move
   * directly to `live`. This property is required in `liveBroadcasts.update`
   * when `part` includes `contentDetails`, and can't be modified once `testing`
   * or `live` starts.
   *
   * @var bool
   */
  public $enableMonitorStream;

  /**
   * Length of the live broadcast delay in milliseconds when
   * `enableMonitorStream` is `true`. The default value is `0`. Nonzero delays
   * aren't supported with `low` or `ultraLow` latency. This property is
   * required in `liveBroadcasts.update` when `part` includes `contentDetails`
   * and `enableMonitorStream` is `true`.
   *
   * @param string $broadcastStreamDelayMs
   */
  public function setBroadcastStreamDelayMs($broadcastStreamDelayMs)
  {
    $this->broadcastStreamDelayMs = $broadcastStreamDelayMs;
  }
  /**
   * @return string
   */
  public function getBroadcastStreamDelayMs()
  {
    return $this->broadcastStreamDelayMs;
  }
  /**
   * Output only. HTML code that embeds a player for the monitor stream,
   * populated when `enableMonitorStream` is `true`.
   *
   * @param string $embedHtml
   */
  public function setEmbedHtml($embedHtml)
  {
    $this->embedHtml = $embedHtml;
  }
  /**
   * @return string
   */
  public function getEmbedHtml()
  {
    return $this->embedHtml;
  }
  /**
   * Whether the monitor stream is enabled for the broadcast. When `true` (the
   * default), YouTube streams event content to a special stream visible only to
   * the broadcaster so you can review the video before going live, and you must
   * change the broadcast status to `testing` before moving to `live`. Set this
   * to `true` to use `broadcastStreamDelayMs`. When `false`, you can move
   * directly to `live`. This property is required in `liveBroadcasts.update`
   * when `part` includes `contentDetails`, and can't be modified once `testing`
   * or `live` starts.
   *
   * @param bool $enableMonitorStream
   */
  public function setEnableMonitorStream($enableMonitorStream)
  {
    $this->enableMonitorStream = $enableMonitorStream;
  }
  /**
   * @return bool
   */
  public function getEnableMonitorStream()
  {
    return $this->enableMonitorStream;
  }
}

// Adding a class alias for backwards compatibility with the previous class name.
class_alias(MonitorStreamInfo::class, 'Google_Service_YouTube_MonitorStreamInfo');
