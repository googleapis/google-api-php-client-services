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

use Google\Service\YouTube\VideoTrainability as VideoTrainabilityModel;

/**
 * The "videoTrainability" collection of methods.
 * Typical usage is:
 *  <code>
 *   $youtubeService = new Google\Service\YouTube(...);
 *   $videoTrainability = $youtubeService->videoTrainability;
 *  </code>
 */
class VideoTrainability extends \Google\Service\Resource
{
  /**
   * Returns the trainability status of a video. Calling this method doesn't
   * require authentication, an API key, or YouTube Data API quota units.
   * Authenticated requests are also accepted. If the requested video isn't found
   * or isn't accessible, the API returns HTTP 200 with `permitted` set to
   * `["None"]`. For method-specific error responses, see [videoTrainability.get e
   * rrors](https://developers.google.com/youtube/data/reference/rest/v3/errors#vi
   * deoTrainability_youtube.videoTrainability.get). (videoTrainability.get)
   *
   * @param array $optParams Optional parameters.
   *
   * @opt_param string id The ID of the video to retrieve. You must provide a
   * video ID.
   * @return VideoTrainabilityModel
   * @throws \Google\Service\Exception
   */
  public function get($optParams = [])
  {
    $params = [];
    $params = array_merge($params, $optParams);
    return $this->call('get', [$params], VideoTrainabilityModel::class);
  }
}

// Adding a class alias for backwards compatibility with the previous class name.
class_alias(VideoTrainability::class, 'Google_Service_YouTube_Resource_VideoTrainability');
