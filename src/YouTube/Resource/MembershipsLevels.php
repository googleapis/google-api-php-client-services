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

use Google\Service\YouTube\MembershipsLevelListResponse;

/**
 * The "membershipsLevels" collection of methods.
 * Typical usage is:
 *  <code>
 *   $youtubeService = new Google\Service\YouTube(...);
 *   $membershipsLevels = $youtubeService->membershipsLevels;
 *  </code>
 */
class MembershipsLevels extends \Google\Service\Resource
{
  /**
   * Returns the approved pricing levels offered by the channel that authorized
   * the API request. This method applies only to the authorized, channel-
   * memberships-enabled YouTube channel (or a channel delegated during OAuth
   * consent where the caller holds monetization read permission). Approved levels
   * are returned in implicit display order (from lowest to highest price) with
   * the following outcomes: * If channel memberships are enabled or paused and
   * the channel has approved pricing levels, the API returns the list of levels.
   * * If channel memberships are enabled or paused with no approved pricing
   * levels, the API returns an empty list. * If channel memberships aren't
   * enabled (or the authenticated account has no channel), the API returns a `400
   * channelMembershipsNotEnabled` error. For method-specific error responses, see
   * [membershipsLevels.list errors](https://developers.google.com/youtube/data/re
   * ference/rest/v3/errors#membershipsLevels_youtube.membershipsLevels.list).
   * (membershipsLevels.listMembershipsLevels)
   *
   * @param string|array $part Required. Specifies a comma-separated list of one
   * or more `membershipsLevel` resource parts that the API response includes.
   * Valid values are `id` and `snippet`. The `id` property is always included in
   * each returned resource, even if you only request `snippet`.
   * @param array $optParams Optional parameters.
   * @return MembershipsLevelListResponse
   * @throws \Google\Service\Exception
   */
  public function listMembershipsLevels($part, $optParams = [])
  {
    $params = ['part' => $part];
    $params = array_merge($params, $optParams);
    return $this->call('list', [$params], MembershipsLevelListResponse::class);
  }
}

// Adding a class alias for backwards compatibility with the previous class name.
class_alias(MembershipsLevels::class, 'Google_Service_YouTube_Resource_MembershipsLevels');
