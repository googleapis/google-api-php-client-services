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

use Google\Service\YouTube\LiveChatBan;

/**
 * The "liveChatBans" collection of methods.
 * Typical usage is:
 *  <code>
 *   $youtubeService = new Google\Service\YouTube(...);
 *   $liveChatBans = $youtubeService->liveChatBans;
 *  </code>
 */
class LiveChatBans extends \Google\Service\Resource
{
  /**
   * Removes a permanent ban that prevents a specific user from contributing to a
   * live chat, enabling the user to rejoin the chat. The API request must be
   * authorized by the channel owner or a moderator of the live chat associated
   * with the ban. Temporary bans can't be removed with this method. If the
   * specified user isn't banned, the method succeeds with an HTTP `204 No
   * Content` status code. For method-specific error responses, see
   * [liveChatBans.delete errors](https://developers.google.com/youtube/data/refer
   * ence/rest/v3/errors#liveChatBans_youtube.liveChatBans.delete). For code
   * examples, see [liveChatBans.delete code snippets](https://developers.google.c
   * om/youtube/data/code_samples/code_snippets?method=liveChatBans.delete).
   * (liveChatBans.delete)
   *
   * @param string $id Required. Identifies the permanent chat ban to remove. The
   * value uniquely identifies both the ban and the chat (use the `id` returned by
   * `liveChatBans.insert` for a permanent ban).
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
   * Bans a specific user from participating in a live chat. The API request must
   * be authorized by the channel owner or a moderator of the live chat associated
   * with the ban. Standard moderators can't ban the channel owner, themselves, or
   * any other moderator. Managing moderators can issue `temporary` (but not
   * `permanent`) bans against standard moderators, and can't ban the channel
   * owner, themselves, or another managing moderator. In the `liveChatBan`
   * request body, specify values for `snippet.liveChatId`, `snippet.type`
   * (`permanent` or `temporary`), and `snippet.bannedUserDetails.channelId`. You
   * can optionally set `snippet.banDurationSeconds` for `temporary` bans
   * (defaults to `300`, maximum `86400`). For method-specific error responses,
   * see [liveChatBans.insert errors](https://developers.google.com/youtube/data/r
   * eference/rest/v3/errors#liveChatBans_youtube.liveChatBans.insert). For code
   * examples, see [liveChatBans.insert code snippets](https://developers.google.c
   * om/youtube/data/code_samples/code_snippets?method=liveChatBans.insert).
   * (liveChatBans.insert)
   *
   * @param string|array $part Required. Serves two purposes in this operation:
   * identifies the properties that the write operation sets and the properties
   * that the API response returns. Set the parameter value to `snippet`.
   * @param LiveChatBan $postBody
   * @param array $optParams Optional parameters.
   * @return LiveChatBan
   * @throws \Google\Service\Exception
   */
  public function insert($part, LiveChatBan $postBody, $optParams = [])
  {
    $params = ['part' => $part, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('insert', [$params], LiveChatBan::class);
  }
}

// Adding a class alias for backwards compatibility with the previous class name.
class_alias(LiveChatBans::class, 'Google_Service_YouTube_Resource_LiveChatBans');
