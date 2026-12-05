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

use Google\Service\YouTube\LiveChatMessageListResponse;

/**
 * The "messages" collection of methods.
 * Typical usage is:
 *  <code>
 *   $youtubeService = new Google\Service\YouTube(...);
 *   $messages = $youtubeService->youtube_v3_liveChat_messages;
 *  </code>
 */
class YoutubeV3LiveChatMessages extends \Google\Service\Resource
{
  /**
   * Establishes a server-streaming connection to receive live chat messages for a
   * specific chat with low latency. When you connect, the API sends recent chat
   * history and continues pushing new messages over the open connection, ordered
   * from oldest to newest within each response. Each stream is short-lived and
   * closes from the server side after about 10 seconds (with a 30-second RPC
   * deadline). Each response includes a `nextPageToken`; call
   * `liveChatMessages.streamList` in a loop, passing the latest `nextPageToken`
   * as `pageToken` whenever the server ends the stream or your client
   * disconnects. For a Python gRPC streaming example, see the [Streaming Live
   * Chat](https://developers.google.com/youtube/data/live/streaming-live-chat)
   * guide. Public live chats can be read with an API key or OAuth 2.0
   * authorization. Private, members-only, or paygated live chats, and viewing
   * active poll tallies as the channel owner or a voter, require OAuth 2.0
   * authorization. For method-specific HTTP REST and gRPC error responses, see
   * [liveChatMessages.streamList errors](https://developers.google.com/youtube/da
   * ta/reference/rest/v3/errors#liveChatMessages_youtube.liveChatMessages.streamL
   * ist). (messages.stream)
   *
   * @param array $optParams Optional parameters.
   *
   * @opt_param string hl Specifies the localization language in which system
   * messages, Super Sticker and gift text, and currency display strings are
   * returned. For example, English (`en-US`, the default) formats currency as
   * `$1.50`, whereas French (`fr`) formats it as `1,50 $`. The value must be a
   * language code returned by [i18nLanguages.list](https://developers.google.com/
   * youtube/data/reference/rest/v3/i18nLanguages/list).
   * @opt_param string liveChatId Required. The ID of the live chat for which
   * messages should be returned. The live chat ID associated with a broadcast is
   * returned in the [liveBroadcast](https://developers.google.com/youtube/data/re
   * ference/rest/v3/liveBroadcasts#LiveBroadcast) resource's `snippet.liveChatId`
   * property or the [video](https://developers.google.com/youtube/data/reference/
   * rest/v3/videos#Video.FIELDS.live_streaming_details) resource's
   * `liveStreamingDetails.activeLiveChatId` property.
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
   * @opt_param string part Required. Specifies a comma-separated list of
   * `liveChatMessage` resource parts that the API response includes. Supported
   * values are `id`, `snippet`, and `authorDetails`.
   * @opt_param string profileImageSize Specifies the square dimensions, in
   * pixels, of user profile images returned in `authorDetails.profileImageUrl`.
   * Acceptable values are `16` to `720`, inclusive. The default value is `88`
   * (88px by 88px); out-of-range values on `liveChatMessages.streamList` fall
   * back to `88`.
   * @return LiveChatMessageListResponse
   * @throws \Google\Service\Exception
   */
  public function stream($optParams = [])
  {
    $params = [];
    $params = array_merge($params, $optParams);
    return $this->call('stream', [$params], LiveChatMessageListResponse::class);
  }
}

// Adding a class alias for backwards compatibility with the previous class name.
class_alias(YoutubeV3LiveChatMessages::class, 'Google_Service_YouTube_Resource_YoutubeV3LiveChatMessages');
