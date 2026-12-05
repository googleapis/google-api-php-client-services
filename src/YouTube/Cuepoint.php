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

class Cuepoint extends \Google\Model
{
  public const CUE_TYPE_cueTypeUnspecified = 'cueTypeUnspecified';
  public const CUE_TYPE_cueTypeAd = 'cueTypeAd';
  /**
   * Required. The cuepoint type. Valid value is `cueTypeAd` (inserts an ad
   * break).
   *
   * @var string
   */
  public $cueType;
  /**
   * Duration of the cuepoint in seconds. Defaults to `30` for broadcasts with
   * fixed-duration ad breaks and `60` otherwise.
   *
   * @var string
   */
  public $durationSecs;
  /**
   * Etag of this resource.
   *
   * @var string
   */
  public $etag;
  /**
   * Output only. Unique identifier assigned by YouTube for the inserted
   * cuepoint resource.
   *
   * @var string
   */
  public $id;
  /**
   * Non-negative offset in milliseconds from the beginning of the broadcast's
   * monitor stream (including the `testing` phase, if applicable) at which to
   * insert the cuepoint; see [Setting time
   * offsets](https://developers.google.com/youtube/data/live/getting-
   * started#Setting_Time_Offsets). Setting this field (including `0`) requires
   * `enableMonitorStream` to be `true`. Omit both `insertionOffsetTimeMs` and
   * `walltimeMs` to insert the cuepoint immediately without requiring a monitor
   * stream. Mutually exclusive with `walltimeMs`.
   *
   * @var string
   */
  public $insertionOffsetTimeMs;
  /**
   * Unix epoch time in milliseconds (`> 0`) at which to insert the cuepoint.
   * Mutually exclusive with `insertionOffsetTimeMs`.
   *
   * @var string
   */
  public $walltimeMs;

  /**
   * Required. The cuepoint type. Valid value is `cueTypeAd` (inserts an ad
   * break).
   *
   * Accepted values: cueTypeUnspecified, cueTypeAd
   *
   * @param self::CUE_TYPE_* $cueType
   */
  public function setCueType($cueType)
  {
    $this->cueType = $cueType;
  }
  /**
   * @return self::CUE_TYPE_*
   */
  public function getCueType()
  {
    return $this->cueType;
  }
  /**
   * Duration of the cuepoint in seconds. Defaults to `30` for broadcasts with
   * fixed-duration ad breaks and `60` otherwise.
   *
   * @param string $durationSecs
   */
  public function setDurationSecs($durationSecs)
  {
    $this->durationSecs = $durationSecs;
  }
  /**
   * @return string
   */
  public function getDurationSecs()
  {
    return $this->durationSecs;
  }
  /**
   * Etag of this resource.
   *
   * @param string $etag
   */
  public function setEtag($etag)
  {
    $this->etag = $etag;
  }
  /**
   * @return string
   */
  public function getEtag()
  {
    return $this->etag;
  }
  /**
   * Output only. Unique identifier assigned by YouTube for the inserted
   * cuepoint resource.
   *
   * @param string $id
   */
  public function setId($id)
  {
    $this->id = $id;
  }
  /**
   * @return string
   */
  public function getId()
  {
    return $this->id;
  }
  /**
   * Non-negative offset in milliseconds from the beginning of the broadcast's
   * monitor stream (including the `testing` phase, if applicable) at which to
   * insert the cuepoint; see [Setting time
   * offsets](https://developers.google.com/youtube/data/live/getting-
   * started#Setting_Time_Offsets). Setting this field (including `0`) requires
   * `enableMonitorStream` to be `true`. Omit both `insertionOffsetTimeMs` and
   * `walltimeMs` to insert the cuepoint immediately without requiring a monitor
   * stream. Mutually exclusive with `walltimeMs`.
   *
   * @param string $insertionOffsetTimeMs
   */
  public function setInsertionOffsetTimeMs($insertionOffsetTimeMs)
  {
    $this->insertionOffsetTimeMs = $insertionOffsetTimeMs;
  }
  /**
   * @return string
   */
  public function getInsertionOffsetTimeMs()
  {
    return $this->insertionOffsetTimeMs;
  }
  /**
   * Unix epoch time in milliseconds (`> 0`) at which to insert the cuepoint.
   * Mutually exclusive with `insertionOffsetTimeMs`.
   *
   * @param string $walltimeMs
   */
  public function setWalltimeMs($walltimeMs)
  {
    $this->walltimeMs = $walltimeMs;
  }
  /**
   * @return string
   */
  public function getWalltimeMs()
  {
    return $this->walltimeMs;
  }
}

// Adding a class alias for backwards compatibility with the previous class name.
class_alias(Cuepoint::class, 'Google_Service_YouTube_Cuepoint');
