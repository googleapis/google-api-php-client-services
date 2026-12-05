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

namespace Google\Service\YouTube\Resource;

use Google\Service\YouTube\VideoAbuseReportReasonListResponse;

/**
 * The "videoAbuseReportReasons" collection of methods.
 * Typical usage is:
 *  <code>
 *   $youtubeService = new Google\Service\YouTube(...);
 *   $videoAbuseReportReasons = $youtubeService->videoAbuseReportReasons;
 *  </code>
 */
class VideoAbuseReportReasons extends \Google\Service\Resource
{
  /**
   * Retrieves a list of reasons that can be used to report abusive videos. For
   * error responses, see [videoAbuseReportReasons.list errors](https://developers
   * .google.com/youtube/data/reference/rest/v3/errors#videoAbuseReportReasons_you
   * tube.videoAbuseReportReasons.list). For code examples, see
   * [videoAbuseReportReasons.list code snippets](https://developers.google.com/yo
   * utube/data/code_samples/code_snippets?method=videoAbuseReportReasons.list).
   * (videoAbuseReportReasons.listVideoAbuseReportReasons)
   *
   * @param string|array $part Required. Specifies the `videoAbuseReportReason`
   * resource parts that the API response includes. Supported values are `id` and
   * `snippet`. Setting `part=snippet` also includes the `id` property in each
   * returned resource. To request multiple parts, pass repeated `part` query
   * parameters (for example, `part=id&part=snippet`) rather than a comma-
   * separated list.
   * @param array $optParams Optional parameters.
   *
   * @opt_param string hl Specifies the language used for text values in the API
   * response. The default value is `en-US`. Specify a hyphenated language code
   * supported by YouTube, such as `en-US`, `es`, or `fr` (available from the [`i1
   * 8nLanguages.list`](https://developers.google.com/youtube/data/reference/rest/
   * v3/i18nLanguages/list) method). Unsupported language codes return an HTTP 400
   * error; underscore locale identifiers such as `fr_FR` fall back to English
   * (`en-US`).
   * @return VideoAbuseReportReasonListResponse
   * @throws \Google\Service\Exception
   */
  public function listVideoAbuseReportReasons($part, $optParams = [])
  {
    $params = ['part' => $part];
    $params = array_merge($params, $optParams);
    return $this->call('list', [$params], VideoAbuseReportReasonListResponse::class);
  }
}

// Adding a class alias for backwards compatibility with the previous class name.
class_alias(VideoAbuseReportReasons::class, 'Google_Service_YouTube_Resource_VideoAbuseReportReasons');
