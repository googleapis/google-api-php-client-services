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

use Google\Service\YouTube\VideoCategoryListResponse;

/**
 * The "videoCategories" collection of methods.
 * Typical usage is:
 *  <code>
 *   $youtubeService = new Google\Service\YouTube(...);
 *   $videoCategories = $youtubeService->videoCategories;
 *  </code>
 */
class VideoCategories extends \Google\Service\Resource
{
  /**
   * Returns a list of categories that can be associated with YouTube videos.
   * Requests don't require OAuth 2.0 authorization; an API key is sufficient. For
   * error responses, see [videoCategories.list errors](https://developers.google.
   * com/youtube/data/reference/rest/v3/errors#videoCategories_youtube.videoCatego
   * ries.list). For code examples, see [videoCategories.list code snippets](https
   * ://developers.google.com/youtube/data/code_samples/code_snippets?method=video
   * Categories.list). (videoCategories.listVideoCategories)
   *
   * @param string|array $part Required. Specifies the `videoCategory` resource
   * properties that the API response includes. Valid values are `id` and
   * `snippet` (the response includes `snippet` even when only `id` is specified).
   * @param array $optParams Optional parameters.
   *
   * @opt_param string hl Specifies the language used for text values in the API
   * response, such as `snippet.title`. Supported values are the language codes
   * returned by [`i18nLanguages.list`](https://developers.google.com/youtube/data
   * /reference/rest/v3/i18nLanguages/list). The default value is `en-US`.
   * @opt_param string id Specifies a comma-separated list of video category IDs
   * for the resources to retrieve (without spaces around commas), or specify `id`
   * multiple times (up to 50 IDs by default). Specify exactly one filter
   * parameter (`id` or `regionCode`). Unrecognized category IDs are omitted from
   * the response.
   * @opt_param string regionCode Instructs the API to return the list of video
   * categories available in the specified country. The parameter value is an [ISO
   * 3166-1 alpha-2](https://en.wikipedia.org/wiki/ISO_3166-1_alpha-2) country
   * code. Specify exactly one filter parameter (`id` or `regionCode`).
   * @return VideoCategoryListResponse
   * @throws \Google\Service\Exception
   */
  public function listVideoCategories($part, $optParams = [])
  {
    $params = ['part' => $part];
    $params = array_merge($params, $optParams);
    return $this->call('list', [$params], VideoCategoryListResponse::class);
  }
}

// Adding a class alias for backwards compatibility with the previous class name.
class_alias(VideoCategories::class, 'Google_Service_YouTube_Resource_VideoCategories');
