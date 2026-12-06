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

use Google\Service\YouTube\PlaylistItem;
use Google\Service\YouTube\PlaylistItemListResponse;

/**
 * The "playlistItems" collection of methods.
 * Typical usage is:
 *  <code>
 *   $youtubeService = new Google\Service\YouTube(...);
 *   $playlistItems = $youtubeService->playlistItems;
 *  </code>
 */
class PlaylistItems extends \Google\Service\Resource
{
  /**
   * Deletes a playlist item. If successful, this method returns an HTTP `204 No
   * Content` response with an empty body. For method-specific error responses,
   * see [playlistItems.delete errors](https://developers.google.com/youtube/data/
   * reference/rest/v3/errors#playlistItems_youtube.playlistItems.delete). For
   * code examples, see [playlistItems.delete code snippets](https://developers.go
   * ogle.com/youtube/data/code_samples/code_snippets?method=playlistItems.delete)
   * . (playlistItems.delete)
   *
   * @param string $id Required. Identifies the playlist item to delete, using the
   * `id` property from a `playlistItem` resource.
   * @param array $optParams Optional parameters.
   *
   * @opt_param string onBehalfOfContentOwner Intended exclusively for YouTube
   * content partners and valid only in an [authorized
   * request](https://developers.google.com/youtube/data/guides/authentication).
   * Indicates that the request's authorization credentials identify a YouTube CMS
   * user acting on behalf of the specified content owner, allowing partners that
   * manage multiple channels to authenticate once and access data for linked
   * channels. The authenticating CMS account must be [linked to the specified
   * content owner](https://support.google.com/youtube/answer/4524878).
   * @throws \Google\Service\Exception
   */
  public function delete($id, $optParams = [])
  {
    $params = ['id' => $id];
    $params = array_merge($params, $optParams);
    return $this->call('delete', [$params]);
  }
  /**
   * Adds a resource to a playlist. In the `PlaylistItem` request body, specify
   * values for `snippet.playlistId` and `snippet.resourceId` (with `kind` set to
   * `youtube#video` and `videoId` set to the video ID). You can optionally set
   * `snippet.position` if the playlist uses manual sorting. All other request
   * body fields (including `contentDetails.note`, `contentDetails.startAt`, and
   * `contentDetails.endAt`) are ignored; call `playlistItems.update` after
   * inserting to set `contentDetails.note`. For method-specific error responses,
   * see [playlistItems.insert errors](https://developers.google.com/youtube/data/
   * reference/rest/v3/errors#playlistItems_youtube.playlistItems.insert). For
   * code examples, see [playlistItems.insert code snippets](https://developers.go
   * ogle.com/youtube/data/code_samples/code_snippets?method=playlistItems.insert)
   * . (playlistItems.insert)
   *
   * @param string|array $part Required. Identifies both the properties that the
   * write operation sets and the properties that the API response includes. Valid
   * values are `contentDetails`, `id`, `snippet`, and `status`. The value must
   * include `snippet`, and any part populated in the request body (other than
   * `id`) must also be listed in `part`.
   * @param PlaylistItem $postBody
   * @param array $optParams Optional parameters.
   *
   * @opt_param string onBehalfOfContentOwner Intended exclusively for YouTube
   * content partners and valid only in an [authorized
   * request](https://developers.google.com/youtube/data/guides/authentication).
   * Indicates that the request's authorization credentials identify a YouTube CMS
   * user acting on behalf of the specified content owner, allowing partners that
   * manage multiple channels to authenticate once and access data for linked
   * channels. The authenticating CMS account must be [linked to the specified
   * content owner](https://support.google.com/youtube/answer/4524878).
   * @return PlaylistItem
   * @throws \Google\Service\Exception
   */
  public function insert($part, PlaylistItem $postBody, $optParams = [])
  {
    $params = ['part' => $part, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('insert', [$params], PlaylistItem::class);
  }
  /**
   * Returns a collection of playlist items that match the API request parameters.
   * You can retrieve all of the playlist items in a specified playlist or
   * retrieve one or more playlist items by their unique IDs. Retrieving items in
   * a public or unlisted playlist doesn't require OAuth 2.0 authorization.
   * Retrieving items in a private playlist or using `onBehalfOfContentOwner`
   * requires authorization. For method-specific error responses, see
   * [playlistItems.list errors](https://developers.google.com/youtube/data/refere
   * nce/rest/v3/errors#playlistItems_youtube.playlistItems.list). For code
   * examples, see [playlistItems.list code snippets](https://developers.google.co
   * m/youtube/data/code_samples/code_snippets?method=playlistItems.list).
   * (playlistItems.listPlaylistItems)
   *
   * @param string|array $part Required. Specifies a comma-separated list of one
   * or more `playlistItem` resource properties that the API response includes. If
   * the parameter identifies a property that contains child properties, the child
   * properties are included in the response. For example, in a `playlistItem`
   * resource, the `snippet` property contains fields such as `title`,
   * `description`, `position`, and `resourceId`. Setting `part=snippet` returns
   * all of those properties. Valid values are `contentDetails`, `id`, `snippet`,
   * and `status`.
   * @param array $optParams Optional parameters.
   *
   * @opt_param string id Specifies a comma-separated list of one or more unique
   * playlist item IDs (up to 50 IDs). Specify exactly one filter parameter (`id`
   * or `playlistId`). When `id` is specified, `maxResults`, `pageToken`, and
   * `videoId` are ignored and all matching items are returned in a single page.
   * @opt_param string maxResults Specifies the maximum number of items returned
   * in the result set. Acceptable values are `0` to `50`, inclusive. The default
   * value is `5`. Applies only when `playlistId` is specified; ignored when `id`
   * is specified.
   * @opt_param string onBehalfOfContentOwner Intended exclusively for YouTube
   * content partners and valid only in an [authorized
   * request](https://developers.google.com/youtube/data/guides/authentication).
   * Indicates that the request's authorization credentials identify a YouTube CMS
   * user acting on behalf of the specified content owner, allowing partners that
   * manage multiple channels to authenticate once and access data for linked
   * channels. The authenticating CMS account must be [linked to the specified
   * content owner](https://support.google.com/youtube/answer/4524878).
   * @opt_param string pageToken Identifies a specific page in the result set to
   * return. In an API response, the `nextPageToken` and `prevPageToken`
   * properties identify other pages that can be retrieved. Applies only when
   * `playlistId` is specified; ignored when `id` is specified.
   * @opt_param string playlistId Specifies the unique ID of the playlist for
   * which you want to retrieve playlist items. Specify exactly one filter
   * parameter (`id` or `playlistId`). Unsupported playlist types (such as watch
   * history or watch later) return an empty list.
   * @opt_param string videoId Specifies that the request returns only playlist
   * items that contain the specified video. Applies only when `playlistId` is
   * specified; ignored when `id` is specified.
   * @return PlaylistItemListResponse
   * @throws \Google\Service\Exception
   */
  public function listPlaylistItems($part, $optParams = [])
  {
    $params = ['part' => $part];
    $params = array_merge($params, $optParams);
    return $this->call('list', [$params], PlaylistItemListResponse::class);
  }
  /**
   * Modifies a playlist item. For example, you can update the item's position in
   * the playlist or its `contentDetails.note`. In the `PlaylistItem` request
   * body, specify values for `id`, `snippet.playlistId`, and `snippet.resourceId`
   * (with `kind` set to `youtube#video` and `videoId` set to the video ID). You
   * can set `snippet.position` (for manually sorted playlists) and
   * `contentDetails.note` (up to 280 characters, when `contentDetails` is
   * included in `part`). If the playlist uses manual sorting and the request
   * omits `snippet.position`, the item moves to position `0`. If `part` includes
   * `contentDetails` and the request omits `contentDetails.note`, any existing
   * note is cleared. All other request body fields (including deprecated
   * `contentDetails.startAt` and `contentDetails.endAt`) are ignored. For method-
   * specific error responses, see [playlistItems.update errors](https://developer
   * s.google.com/youtube/data/reference/rest/v3/errors#playlistItems_youtube.play
   * listItems.update). For code examples, see [playlistItems.update code snippets
   * ](https://developers.google.com/youtube/data/code_samples/code_snippets?metho
   * d=playlistItems.update). (playlistItems.update)
   *
   * @param string|array $part Required. Identifies both the properties that the
   * write operation sets and the properties that the API response includes. Valid
   * values are `contentDetails`, `id`, `snippet`, and `status`. The value must
   * include `snippet`, and any part populated in the request body (other than
   * `id`) must also be listed in `part`. Updating a part overwrites mutable
   * properties in that part. For example, if `part` includes `contentDetails`,
   * `contentDetails.note` is updated to the value in the request body or cleared
   * if omitted. On a manually sorted playlist, omitting `snippet.position` moves
   * the item to position `0`.
   * @param PlaylistItem $postBody
   * @param array $optParams Optional parameters.
   *
   * @opt_param string onBehalfOfContentOwner Intended exclusively for YouTube
   * content partners and valid only in an [authorized
   * request](https://developers.google.com/youtube/data/guides/authentication).
   * Indicates that the request's authorization credentials identify a YouTube CMS
   * user acting on behalf of the specified content owner, allowing partners that
   * manage multiple channels to authenticate once and access data for linked
   * channels. The authenticating CMS account must be [linked to the specified
   * content owner](https://support.google.com/youtube/answer/4524878).
   * @return PlaylistItem
   * @throws \Google\Service\Exception
   */
  public function update($part, PlaylistItem $postBody, $optParams = [])
  {
    $params = ['part' => $part, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('update', [$params], PlaylistItem::class);
  }
}

// Adding a class alias for backwards compatibility with the previous class name.
class_alias(PlaylistItems::class, 'Google_Service_YouTube_Resource_PlaylistItems');
