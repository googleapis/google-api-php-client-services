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

use Google\Service\YouTube\MemberListResponse;

/**
 * The "members" collection of methods.
 * Typical usage is:
 *  <code>
 *   $youtubeService = new Google\Service\YouTube(...);
 *   $members = $youtubeService->members;
 *  </code>
 */
class Members extends \Google\Service\Resource
{
  /**
   * Retrieves a list of members that match the request criteria for a channel.
   * The request must be authorized for a channel-memberships-enabled YouTube
   * channel by the channel owner or by a user who selected that channel during
   * OAuth consent and can view its revenue reports or manage its settings. Access
   * is restricted to allowlisted projects; reach out to your YouTube Partner
   * Manager to request access. For method-specific error responses, see
   * [members.list errors](https://developers.google.com/youtube/data/reference/re
   * st/v3/errors#members_youtube.members.list). (members.listMembers)
   *
   * @param string|array $part Required. Specifies the `member` resource parts
   * that the API response includes. Set the parameter value to `snippet`.
   * @param array $optParams Optional parameters.
   *
   * @opt_param string filterByMemberChannelId Specifies a comma-separated list of
   * YouTube channel IDs (for example, `UC_1,UC_2,UC_3`) to check the membership
   * status of specific users. Only members in this list are included in the
   * response, and unrecognized channel IDs are ignored. Up to 100 channel IDs can
   * be specified per call.
   * @opt_param string hasAccessToLevel Specifies a membership level ID that sets
   * the minimum level members in the result set must have access to. Corresponds
   * to the [`id`](https://developers.google.com/youtube/data/reference/rest/v3/me
   * mbershipsLevels#MembershipsLevel.FIELDS.id) property of a `membershipsLevel`
   * resource.
   * @opt_param string maxResults Specifies the maximum number of items returned
   * in the result set. Acceptable values are `0` to `1000`, inclusive. The
   * default value is `5`.
   * @opt_param string mode Specifies which channel members to return. The default
   * value is `all_current`. * `all_current` (default): Returns current members
   * from newest to oldest. The end of the list is reached when the response
   * doesn't contain a `nextPageToken`. * `updates`: Returns only members that
   * joined, rejoined, or upgraded since the previous API call, ordered from
   * oldest update to newest. The first call without a `pageToken` starts a new
   * update stream and returns no members; poll with the returned `nextPageToken`
   * before it expires to retrieve subsequent updates. Every `updates` response
   * includes a `nextPageToken`.
   * @opt_param string pageToken Identifies a specific page in the result set to
   * return. Use the `nextPageToken` value from a previous API response. Each
   * token is specific to the `mode` used in the original request; passing a token
   * with a different `mode` returns HTTP 400 `invalidMode`. Tokens expire after a
   * limited time and return HTTP 400 `invalidPageToken` if reused after
   * expiration.
   * @return MemberListResponse
   * @throws \Google\Service\Exception
   */
  public function listMembers($part, $optParams = [])
  {
    $params = ['part' => $part];
    $params = array_merge($params, $optParams);
    return $this->call('list', [$params], MemberListResponse::class);
  }
}

// Adding a class alias for backwards compatibility with the previous class name.
class_alias(Members::class, 'Google_Service_YouTube_Resource_Members');
