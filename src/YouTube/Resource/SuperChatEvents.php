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

use Google\Service\YouTube\SuperChatEventListResponse;

/**
 * The "superChatEvents" collection of methods.
 * Typical usage is:
 *  <code>
 *   $youtubeService = new Google\Service\YouTube(...);
 *   $superChatEvents = $youtubeService->superChatEvents;
 *  </code>
 */
class SuperChatEvents extends \Google\Service\Resource
{
  /**
   * Lists Super Chat and Super Sticker events for a channel's live streams.
   * Initial requests without a `pageToken` return up to `maxResults` (default
   * `5`, maximum `50`) recent events from the previous 30 days, ordered from
   * newest to oldest, and set `nextPageToken` to poll for newer events.
   * Continuation requests with a `pageToken` select the oldest unreturned events
   * newer than the token timestamp from the 50 most recent events so pages
   * advance chronologically, while items within each page are ordered from newest
   * to oldest. If more than 50 events newer than the token exist, older
   * unreturned events are skipped. Removed events and events from blocked users
   * are omitted. For method-specific error responses, see [superChatEvents.list e
   * rrors](https://developers.google.com/youtube/data/reference/rest/v3/errors#su
   * perChatEvents_youtube.superChatEvents.list). For code examples, see
   * [superChatEvents.list code snippets](https://developers.google.com/youtube/da
   * ta/code_samples/code_snippets?method=superChatEvents.list).
   * (superChatEvents.listSuperChatEvents)
   *
   * @param string|array $part Required. Specifies the `superChatEvent` resource
   * parts that the API response includes. Supported values are `id` and
   * `snippet`. Both `id` and `snippet` are always returned in the response
   * regardless of which supported value is requested. Other values return an
   * `unknownPart` error.
   * @param array $optParams Optional parameters.
   *
   * @opt_param string hl Specifies the language used to format
   * `snippet.displayString` and localize `snippet.superStickerMetadata.altText`.
   * The value must be a language code included in the list returned by the [`i18n
   * Languages.list`](https://developers.google.com/youtube/data/reference/rest/v3
   * /i18nLanguages/list) method. The default value is `en-US`, which formats
   * display strings using English conventions (for example, `$1.00` rather than
   * `1,00 $`).
   * @opt_param string maxResults Specifies the maximum number of items returned
   * in the result set. Acceptable values are `1` to `50`, inclusive. The default
   * value is `5`.
   * @opt_param string pageToken Identifies a specific page in the result set to
   * return. In an API response, the `nextPageToken` property identifies the next
   * page of newer events that can be retrieved.
   * @return SuperChatEventListResponse
   * @throws \Google\Service\Exception
   */
  public function listSuperChatEvents($part, $optParams = [])
  {
    $params = ['part' => $part];
    $params = array_merge($params, $optParams);
    return $this->call('list', [$params], SuperChatEventListResponse::class);
  }
}

// Adding a class alias for backwards compatibility with the previous class name.
class_alias(SuperChatEvents::class, 'Google_Service_YouTube_Resource_SuperChatEvents');
