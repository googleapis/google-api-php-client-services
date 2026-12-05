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

class VideoAbuseReport extends \Google\Model
{
  /**
   * Additional comments regarding the abuse report.
   *
   * @var string
   */
  public $comments;
  /**
   * Identifies a language spoken by the reporter (for example, `en-US`) or the
   * language in which the content was viewed.
   *
   * @var string
   */
  public $language;
  /**
   * Required. The high-level, or primary, reason that the content is abusive.
   * The value is an abuse report reason ID from the `id` property of a resource
   * returned by [`videoAbuseReportReasons.list`](https://developers.google.com/
   * youtube/data/reference/rest/v3/videoAbuseReportReasons/list).
   *
   * @var string
   */
  public $reasonId;
  /**
   * The specific, or secondary, reason that this content is abusive (if
   * available). The value is a `snippet.secondaryReasons[].id` value returned
   * by [`videoAbuseReportReasons.list`](https://developers.google.com/youtube/d
   * ata/reference/rest/v3/videoAbuseReportReasons/list) that is a valid
   * secondary reason for the primary reason.
   *
   * @var string
   */
  public $secondaryReasonId;
  /**
   * Required. The ID that YouTube uses to uniquely identify the video being
   * reported for containing abusive content.
   *
   * @var string
   */
  public $videoId;

  /**
   * Additional comments regarding the abuse report.
   *
   * @param string $comments
   */
  public function setComments($comments)
  {
    $this->comments = $comments;
  }
  /**
   * @return string
   */
  public function getComments()
  {
    return $this->comments;
  }
  /**
   * Identifies a language spoken by the reporter (for example, `en-US`) or the
   * language in which the content was viewed.
   *
   * @param string $language
   */
  public function setLanguage($language)
  {
    $this->language = $language;
  }
  /**
   * @return string
   */
  public function getLanguage()
  {
    return $this->language;
  }
  /**
   * Required. The high-level, or primary, reason that the content is abusive.
   * The value is an abuse report reason ID from the `id` property of a resource
   * returned by [`videoAbuseReportReasons.list`](https://developers.google.com/
   * youtube/data/reference/rest/v3/videoAbuseReportReasons/list).
   *
   * @param string $reasonId
   */
  public function setReasonId($reasonId)
  {
    $this->reasonId = $reasonId;
  }
  /**
   * @return string
   */
  public function getReasonId()
  {
    return $this->reasonId;
  }
  /**
   * The specific, or secondary, reason that this content is abusive (if
   * available). The value is a `snippet.secondaryReasons[].id` value returned
   * by [`videoAbuseReportReasons.list`](https://developers.google.com/youtube/d
   * ata/reference/rest/v3/videoAbuseReportReasons/list) that is a valid
   * secondary reason for the primary reason.
   *
   * @param string $secondaryReasonId
   */
  public function setSecondaryReasonId($secondaryReasonId)
  {
    $this->secondaryReasonId = $secondaryReasonId;
  }
  /**
   * @return string
   */
  public function getSecondaryReasonId()
  {
    return $this->secondaryReasonId;
  }
  /**
   * Required. The ID that YouTube uses to uniquely identify the video being
   * reported for containing abusive content.
   *
   * @param string $videoId
   */
  public function setVideoId($videoId)
  {
    $this->videoId = $videoId;
  }
  /**
   * @return string
   */
  public function getVideoId()
  {
    return $this->videoId;
  }
}

// Adding a class alias for backwards compatibility with the previous class name.
class_alias(VideoAbuseReport::class, 'Google_Service_YouTube_VideoAbuseReport');
