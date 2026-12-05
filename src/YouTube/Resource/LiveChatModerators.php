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

use Google\Service\YouTube\LiveChatModerator;
use Google\Service\YouTube\LiveChatModeratorListResponse;

/**
 * The "liveChatModerators" collection of methods.
 * Typical usage is:
 *  <code>
 *   $youtubeService = new Google\Service\YouTube(...);
 *   $liveChatModerators = $youtubeService->liveChatModerators;
 *  </code>
 */
class LiveChatModerators extends \Google\Service\Resource
{
  /**
   * Removes a moderator from a live chat. Removal applies to all live chats on
   * the channel that owns the live chat. Requests must be authorized by the owner
   * of the live chat's channel or a user with channel-level comment management
   * permissions (such as a YouTube Studio Manager or Editor). This method removes
   * either a standard or managing moderator, and succeeds with HTTP 204 if the
   * target user is already not a moderator. For method-specific error responses,
   * see [liveChatModerators.delete errors](https://developers.google.com/youtube/
   * data/reference/rest/v3/errors#liveChatModerators_youtube.liveChatModerators.d
   * elete). For code examples, see [liveChatModerators.delete code snippets](http
   * s://developers.google.com/youtube/data/code_samples/code_snippets?method=live
   * ChatModerators.delete). (liveChatModerators.delete)
   *
   * @param string $id Required. Identifies the chat moderator to remove. The
   * value uniquely identifies both the moderator and the live chat, as returned
   * by `liveChatModerators.list` or `liveChatModerators.insert`.
   * @param array $optParams Optional parameters.
   * @throws \Google\Service\Exception
   */
  public function delete($id, $optParams = [])
  {
    $params = ['id' => $id];
    $params = array_merge($params, $optParams);
    return $this->call('delete', [$params]);
  }
  /**
   * Adds a standard moderator to a live chat. The moderator role applies to all
   * live chats on the channel that owns the live chat. Requests must be
   * authorized by the owner of the live chat's channel or a user with channel-
   * level comment management permissions (such as a YouTube Studio Manager or
   * Editor). In the request body, provide a `liveChatModerator` resource with
   * values for the following required properties: * `snippet.liveChatId` *
   * `snippet.moderatorDetails.channelId` Adding a user who is already a standard
   * or managing moderator succeeds without changing their role and returns the
   * moderator resource. For method-specific error responses, see
   * [liveChatModerators.insert errors](https://developers.google.com/youtube/data
   * /reference/rest/v3/errors#liveChatModerators_youtube.liveChatModerators.inser
   * t). For code examples, see [liveChatModerators.insert code snippets](https://
   * developers.google.com/youtube/data/code_samples/code_snippets?method=liveChat
   * Moderators.insert). (liveChatModerators.insert)
   *
   * @param string|array $part Required. The *part* parameter serves two purposes
   * in this operation. It identifies the properties that the write operation will
   * set as well as the properties that the API response returns. Set the
   * parameter value to snippet .
   * @param LiveChatModerator $postBody
   * @param array $optParams Optional parameters.
   * @return LiveChatModerator
   * @throws \Google\Service\Exception
   */
  public function insert($part, LiveChatModerator $postBody, $optParams = [])
  {
    $params = ['part' => $part, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('insert', [$params], LiveChatModerator::class);
  }
  /**
   * Lists standard moderators for a live chat. Requests must be authorized by the
   * owner of the live chat's channel or a user with channel-level comment
   * management permissions (such as a YouTube Studio Manager or Editor). Managing
   * moderators and inactive channels are omitted from results. For method-
   * specific error responses, see [liveChatModerators.list errors](https://develo
   * pers.google.com/youtube/data/reference/rest/v3/errors#liveChatModerators_yout
   * ube.liveChatModerators.list). For code examples, see [liveChatModerators.list
   * code snippets](https://developers.google.com/youtube/data/code_samples/code_s
   * nippets?method=liveChatModerators.list).
   * (liveChatModerators.listLiveChatModerators)
   *
   * @param string $liveChatId Required. Specifies the YouTube live chat for which
   * the API returns moderators. The live chat ID associated with a broadcast is
   * returned in the [liveBroadcast](https://developers.google.com/youtube/data/re
   * ference/rest/v3/liveBroadcasts#LiveBroadcast) resource's `snippet.liveChatId`
   * property.
   * @param string|array $part Required. The *part* parameter specifies the
   * liveChatModerator resource parts that the API response will include.
   * Supported values are id and snippet.
   * @param array $optParams Optional parameters.
   *
   * @opt_param string maxResults Specifies the maximum number of items returned
   * in the result set. Acceptable values are `0` to `50`, inclusive. The default
   * value is `5`.
   * @opt_param string pageToken The *pageToken* parameter identifies a specific
   * page in the result set that should be returned. In an API response, the
   * nextPageToken and prevPageToken properties identify other pages that could be
   * retrieved.
   * @return LiveChatModeratorListResponse
   * @throws \Google\Service\Exception
   */
  public function listLiveChatModerators($liveChatId, $part, $optParams = [])
  {
    $params = ['liveChatId' => $liveChatId, 'part' => $part];
    $params = array_merge($params, $optParams);
    return $this->call('list', [$params], LiveChatModeratorListResponse::class);
  }
}

// Adding a class alias for backwards compatibility with the previous class name.
class_alias(LiveChatModerators::class, 'Google_Service_YouTube_Resource_LiveChatModerators');
