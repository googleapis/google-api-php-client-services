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

class InvideoTiming extends \Google\Model
{
  /**
   * The `offsetMs` value specifies a time offset from the start of the video.
   */
  public const TYPE_offsetFromStart = 'offsetFromStart';
  /**
   * The `offsetMs` value specifies a time offset from the end of the video.
   */
  public const TYPE_offsetFromEnd = 'offsetFromEnd';
  /**
   * The length of time, in milliseconds, that the watermark image displays. If
   * specified, the value must be at least `1000` milliseconds, and when `type`
   * is `offsetFromEnd`, `durationMs` must not exceed `offsetMs`. If omitted,
   * the watermark remains visible until the end of the video. If the video has
   * end screens, the watermark is hidden before they appear, even when
   * `durationMs` is set.
   *
   * @var string
   */
  public $durationMs;
  /**
   * Required. The time offset, in milliseconds, that determines when the
   * watermark image appears during video playback. Depending on `type`, this
   * value represents an offset from the start (`offsetFromStart`) or end
   * (`offsetFromEnd`) of the video. When `type` is `offsetFromEnd`, `offsetMs`
   * must be at least `1000` milliseconds.
   *
   * @var string
   */
  public $offsetMs;
  /**
   * Required. The timing method that determines when the watermark image
   * appears during video playback. If the value is `offsetFromStart`,
   * `offsetMs` represents an offset from the start of the video. If the value
   * is `offsetFromEnd`, `offsetMs` represents an offset from the end of the
   * video.
   *
   * @var string
   */
  public $type;

  /**
   * The length of time, in milliseconds, that the watermark image displays. If
   * specified, the value must be at least `1000` milliseconds, and when `type`
   * is `offsetFromEnd`, `durationMs` must not exceed `offsetMs`. If omitted,
   * the watermark remains visible until the end of the video. If the video has
   * end screens, the watermark is hidden before they appear, even when
   * `durationMs` is set.
   *
   * @param string $durationMs
   */
  public function setDurationMs($durationMs)
  {
    $this->durationMs = $durationMs;
  }
  /**
   * @return string
   */
  public function getDurationMs()
  {
    return $this->durationMs;
  }
  /**
   * Required. The time offset, in milliseconds, that determines when the
   * watermark image appears during video playback. Depending on `type`, this
   * value represents an offset from the start (`offsetFromStart`) or end
   * (`offsetFromEnd`) of the video. When `type` is `offsetFromEnd`, `offsetMs`
   * must be at least `1000` milliseconds.
   *
   * @param string $offsetMs
   */
  public function setOffsetMs($offsetMs)
  {
    $this->offsetMs = $offsetMs;
  }
  /**
   * @return string
   */
  public function getOffsetMs()
  {
    return $this->offsetMs;
  }
  /**
   * Required. The timing method that determines when the watermark image
   * appears during video playback. If the value is `offsetFromStart`,
   * `offsetMs` represents an offset from the start of the video. If the value
   * is `offsetFromEnd`, `offsetMs` represents an offset from the end of the
   * video.
   *
   * Accepted values: offsetFromStart, offsetFromEnd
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
class_alias(InvideoTiming::class, 'Google_Service_YouTube_InvideoTiming');
