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

use Google\Service\YouTube\LiveChatMessage;
use Google\Service\YouTube\LiveChatMessageListResponse;

/**
 * The "liveChatMessages" collection of methods.
 * Typical usage is:
 *  <code>
 *   $youtubeService = new Google\Service\YouTube(...);
 *   $liveChatMessages = $youtubeService->liveChatMessages;
 *  </code>
 */
class LiveChatMessages extends \Google\Service\Resource
{
  /**
   * Deletes a chat message. The request must be authorized by the channel owner,
   * a moderator of the live chat, or the author of the message. Poll messages
   * can't be deleted with this method; use [liveChatMessages.transition](https://
   * developers.google.com/youtube/data/reference/rest/v3/liveChatMessages/transit
   * ion) to close an active poll. If successful, this method returns an HTTP
   * `204` (`No Content`) response. For method-specific error responses, see
   * [liveChatMessages.delete errors](https://developers.google.com/youtube/data/r
   * eference/rest/v3/errors#liveChatMessages_youtube.liveChatMessages.delete).
   * For code examples, see [liveChatMessages.delete code snippets](https://develo
   * pers.google.com/youtube/data/code_samples/code_snippets?method=liveChatMessag
   * es.delete). (liveChatMessages.delete)
   *
   * @param string $id Required. Specifies the YouTube live chat message ID of the
   * resource to delete.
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
   * Adds a text message or a poll to a live chat. Provide a `liveChatMessage`
   * resource in the request body with these required properties: *
   * `snippet.liveChatId`: The live chat ID for the target broadcast. *
   * `snippet.type`: Either `textMessageEvent` or `pollEvent`. * For
   * `textMessageEvent`, include `snippet.textMessageDetails.messageText`. * For
   * `pollEvent` (requires channel owner or content manager authorization, with at
   * most one active poll per chat), include `snippet.pollDetails.metadata` with:
   * * `questionText`: Poll question text (up to 100 characters). * `options`:
   * Between 2 and 4 items displayed in the order listed, each setting
   * `optionText` (up to 35 characters). Do not set `tally` or
   * `snippet.pollDetails.status`. For method-specific error responses, see
   * [liveChatMessages.insert errors](https://developers.google.com/youtube/data/r
   * eference/rest/v3/errors#liveChatMessages_youtube.liveChatMessages.insert).
   * For code examples, see [liveChatMessages.insert code snippets](https://develo
   * pers.google.com/youtube/data/code_samples/code_snippets?method=liveChatMessag
   * es.insert). (liveChatMessages.insert)
   *
   * @param string|array $part Required. Specifies the properties that the write
   * operation sets and the resource parts that the API response includes. This
   * parameter must include `snippet`, and can also include `id` and
   * `authorDetails`.
   * @param LiveChatMessage $postBody
   * @param array $optParams Optional parameters.
   * @return LiveChatMessage
   * @throws \Google\Service\Exception
   */
  public function insert($part, LiveChatMessage $postBody, $optParams = [])
  {
    $params = ['part' => $part, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('insert', [$params], LiveChatMessage::class);
  }
  /**
   * Lists live chat messages for a specific chat. To reduce polling and avoid
   * exceeding your quota, use [liveChatMessages.streamList](https://developers.go
   * ogle.com/youtube/data/reference/rest/v3/liveChatMessages/streamList) to
   * receive new messages pushed from the server as they become available. On your
   * first request, the API returns recent chat history ordered from oldest to
   * newest. Use `nextPageToken` from the response as the `pageToken` parameter in
   * your next request to retrieve subsequent messages after waiting at least
   * `pollingIntervalMillis` milliseconds. Public live chats can be read with an
   * API key or OAuth 2.0 authorization. Private, members-only, or paygated live
   * chats, and viewing active poll tallies as the channel owner or a voter,
   * require OAuth 2.0 authorization. For method-specific error responses, see
   * [liveChatMessages.list errors](https://developers.google.com/youtube/data/ref
   * erence/rest/v3/errors#liveChatMessages_youtube.liveChatMessages.list). For
   * code examples, see [liveChatMessages.list code snippets](https://developers.g
   * oogle.com/youtube/data/code_samples/code_snippets?method=liveChatMessages.lis
   * t). (liveChatMessages.listLiveChatMessages)
   *
   * @param string $liveChatId Required. The ID of the live chat for which
   * messages should be returned. The live chat ID associated with a broadcast is
   * returned in the [liveBroadcast](https://developers.google.com/youtube/data/re
   * ference/rest/v3/liveBroadcasts#LiveBroadcast) resource's `snippet.liveChatId`
   * property or the [video](https://developers.google.com/youtube/data/reference/
   * rest/v3/videos#Video.FIELDS.live_streaming_details) resource's
   * `liveStreamingDetails.activeLiveChatId` property.
   * @param string|array $part Required. Specifies a comma-separated list of
   * `liveChatMessage` resource parts that the API response includes. Supported
   * values are `id`, `snippet`, and `authorDetails`.
   * @param array $optParams Optional parameters.
   *
   * @opt_param string hl Specifies the localization language in which system
   * messages, Super Sticker and gift text, and currency display strings are
   * returned. For example, English (`en-US`, the default) formats currency as
   * `$1.50`, whereas French (`fr`) formats it as `1,50 $`. The value must be a
   * language code returned by [i18nLanguages.list](https://developers.google.com/
   * youtube/data/reference/rest/v3/i18nLanguages/list).
   * @opt_param string maxResults Specifies the maximum number of items returned
   * in the result set. Acceptable values are `200` to `2000`, inclusive (enforced
   * on `liveChatMessages.list`), and the default value is `500`. On
   * `liveChatMessages.streamList`, this caps each streamed response batch. An
   * initial request made without a `pageToken` returns only the most recent
   * messages (up to 75 messages plus ticker and gift events, which can be fewer
   * than `maxResults`) and doesn't retrieve older messages.
   * @opt_param string pageToken Identifies a specific page in the result set to
   * retrieve. Pass the `nextPageToken` property from a previous response to fetch
   * subsequent messages, or to reopen `liveChatMessages.streamList` in a loop
   * after the server closes the stream or your client disconnects.
   * @opt_param string profileImageSize Specifies the square dimensions, in
   * pixels, of user profile images returned in `authorDetails.profileImageUrl`.
   * Acceptable values are `16` to `720`, inclusive. The default value is `88`
   * (88px by 88px); out-of-range values on `liveChatMessages.streamList` fall
   * back to `88`.
   * @return LiveChatMessageListResponse
   * @throws \Google\Service\Exception
   */
  public function listLiveChatMessages($liveChatId, $part, $optParams = [])
  {
    $params = ['liveChatId' => $liveChatId, 'part' => $part];
    $params = array_merge($params, $optParams);
    return $this->call('list', [$params], LiveChatMessageListResponse::class);
  }
  /**
   * Transitions the status of a live chat poll message to close an active poll.
   * Setting `status` to `closed` ends an active poll and returns the final
   * results when `part` includes `snippet`. Before calling this method, confirm
   * that `snippet.pollDetails.status` is `active`. The request must be authorized
   * by the channel owner or content manager. For method-specific error responses,
   * see [liveChatMessages.transition errors](https://developers.google.com/youtub
   * e/data/reference/rest/v3/errors#liveChatMessages_youtube.liveChatMessages.tra
   * nsition). (liveChatMessages.transition)
   *
   * @param array $optParams Optional parameters.
   *
   * @opt_param string id Required. The ID that uniquely identifies the chat
   * message event to transition.
   * @opt_param string status Required. The target status for the chat message
   * event. You can only transition to `closed` (ending the poll), and the poll's
   * `snippet.pollDetails.status` must be `active`.
   * @return LiveChatMessage
   * @throws \Google\Service\Exception
   */
  public function transition($optParams = [])
  {
    $params = [];
    $params = array_merge($params, $optParams);
    return $this->call('transition', [$params], LiveChatMessage::class);
  }
}

// Adding a class alias for backwards compatibility with the previous class name.
class_alias(LiveChatMessages::class, 'Google_Service_YouTube_Resource_LiveChatMessages');
