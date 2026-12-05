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

use Google\Service\YouTube\Playlist;
use Google\Service\YouTube\PlaylistListResponse;

/**
 * The "playlists" collection of methods.
 * Typical usage is:
 *  <code>
 *   $youtubeService = new Google\Service\YouTube(...);
 *   $playlists = $youtubeService->playlists;
 *  </code>
 */
class Playlists extends \Google\Service\Resource
{
  /**
   * Deletes a playlist. If successful, this method returns an HTTP `204 No
   * Content` response with an empty body. Only standard user playlists (`PL`
   * prefix) can be deleted; other playlist types fail with `400
   * playlistOperationUnsupported`. For method-specific error responses, see
   * [playlists.delete errors](https://developers.google.com/youtube/data/referenc
   * e/rest/v3/errors#playlists_youtube.playlists.delete). For code examples, see
   * [playlists.delete code snippets](https://developers.google.com/youtube/data/c
   * ode_samples/code_snippets?method=playlists.delete). (playlists.delete)
   *
   * @param string $id Required. Specifies the YouTube playlist ID of the playlist
   * to delete, using the `id` property from a `playlist` resource.
   * @param array $optParams Optional parameters.
   *
   * @opt_param string onBehalfOfContentOwner Intended exclusively for YouTube
   * content partners and valid only in an [authorized
   * request](https://developers.google.com/youtube/data/guides/authentication).
   * Indicates that the request's authorization credentials identify a YouTube CMS
   * user acting on behalf of the specified content owner, allowing partners that
   * manage multiple channels to authenticate once and manage playlists for linked
   * channels.
   * @throws \Google\Service\Exception
   */
  public function delete($id, $optParams = [])
  {
    $params = ['id' => $id];
    $params = array_merge($params, $optParams);
    return $this->call('delete', [$params]);
  }
  /**
   * Creates a playlist. In the `Playlist` request body, specify `snippet.title`
   * (required). You can also set `snippet.description`,
   * `snippet.defaultLanguage`, `status.privacyStatus` (defaults to `private` when
   * omitted), and `localizations` (requires `snippet.defaultLanguage` and
   * `localizations` in `part`). Every resource part included in the request body
   * must also be listed in the `part` parameter. You can't set
   * `status.podcastStatus` when creating a playlist; use [`playlists.update`](htt
   * ps://developers.google.com/youtube/data/reference/rest/v3/playlists/update)
   * after uploading a square playlist image. For method-specific error responses,
   * see [playlists.insert errors](https://developers.google.com/youtube/data/refe
   * rence/rest/v3/errors#playlists_youtube.playlists.insert). For code examples,
   * see [playlists.insert code snippets](https://developers.google.com/youtube/da
   * ta/code_samples/code_snippets?method=playlists.insert). (playlists.insert)
   *
   * @param string|array $part Required. Identifies the `playlist` resource
   * properties that the write operation sets as well as the properties that the
   * API response includes. Valid values are `contentDetails`, `id`,
   * `localizations`, `player`, `snippet`, and `status`. You must include
   * `snippet` and any other writable part (`status` or `localizations`) provided
   * in the request body.
   * @param Playlist $postBody
   * @param array $optParams Optional parameters.
   *
   * @opt_param string onBehalfOfContentOwner Intended exclusively for YouTube
   * content partners and valid only in an [authorized
   * request](https://developers.google.com/youtube/data/guides/authentication).
   * Indicates that the request's authorization credentials identify a YouTube CMS
   * user acting on behalf of the specified content owner, allowing partners that
   * manage multiple channels to authenticate once and act on behalf of linked
   * channels. You must also specify `onBehalfOfContentOwnerChannel` when using
   * this parameter.
   * @opt_param string onBehalfOfContentOwnerChannel Intended exclusively for
   * YouTube content partners and valid only in an [authorized
   * request](https://developers.google.com/youtube/data/guides/authentication).
   * Specifies the YouTube channel ID of the channel for which the playlist is
   * being created. This parameter is required when `onBehalfOfContentOwner` is
   * specified, and can only be used together with it. Both the authenticating CMS
   * account and the specified channel must be linked to the content owner
   * identified by `onBehalfOfContentOwner`.
   * @return Playlist
   * @throws \Google\Service\Exception
   */
  public function insert($part, Playlist $postBody, $optParams = [])
  {
    $params = ['part' => $part, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('insert', [$params], Playlist::class);
  }
  /**
   * Returns a collection of playlists that match the API request parameters. For
   * example, you can retrieve all playlists that the authenticated user owns, or
   * retrieve one or more playlists by their unique IDs. Unauthenticated requests
   * (using an API key) can retrieve public playlists using `channelId`, or public
   * and unlisted playlists using `id`. Retrieving private playlists, listing
   * unlisted playlists using `channelId`, using `mine=true`, or specifying
   * `onBehalfOfContentOwner` requires OAuth 2.0 authorization. For method-
   * specific error responses, see [playlists.list errors](https://developers.goog
   * le.com/youtube/data/reference/rest/v3/errors#playlists_youtube.playlists.list
   * ). For code examples, see [playlists.list code snippets](https://developers.g
   * oogle.com/youtube/data/code_samples/code_snippets?method=playlists.list).
   * (playlists.listPlaylists)
   *
   * @param string|array $part Required. Specifies a comma-separated list of one
   * or more `playlist` resource properties that the API response includes. If the
   * parameter identifies a property that contains child properties, the child
   * properties are included in the response. For example, in a `playlist`
   * resource, `snippet` contains properties such as `title`, `description`,
   * `channelId`, and `publishedAt`, so setting `part=snippet` returns all of
   * those properties. Valid values are `contentDetails`, `id`, `localizations`,
   * `player`, `snippet`, and `status`.
   * @param array $optParams Optional parameters.
   *
   * @opt_param string channelId Specifies a YouTube channel ID to return that
   * channel's playlists. Specify exactly one filter parameter (`channelId`, `id`,
   * or `mine`). Unauthenticated requests return public playlists; authenticated
   * requests by the channel owner or an authorized content owner also return
   * private and unlisted playlists.
   * @opt_param string hl Instructs the API to retrieve localized resource
   * metadata for a specific [application language that YouTube supports](https://
   * developers.google.com/youtube/data/reference/rest/v3/i18nLanguages). The
   * value must be a language code returned by [`i18nLanguages.list`](https://deve
   * lopers.google.com/youtube/data/reference/rest/v3/i18nLanguages/list). When
   * localized details are available in that language, `snippet.localized`
   * contains the localized values; otherwise, `snippet.localized` contains
   * details in the playlist's default language.
   * @opt_param string id Specifies a comma-separated list of up to 50 YouTube
   * playlist IDs for the resources to retrieve. Specify exactly one filter
   * parameter (`channelId`, `id`, or `mine`). Unreadable or unsupported playlist
   * IDs are omitted from the response.
   * @opt_param string maxResults Specifies the maximum number of items returned
   * in the result set. Acceptable values are `0` to `50`, inclusive. The default
   * value is `5`. Setting `0` returns an empty result set. When filtering by
   * `id`, non-zero values are still validated and populate pagination metadata
   * (`pageInfo.resultsPerPage` and page tokens), but do not limit the returned
   * `items`.
   * @opt_param bool mine Set this parameter's value to `true` to return only
   * playlists owned by the authenticated user. Requires OAuth 2.0 authorization,
   * and setting `false` returns an error. Specify exactly one filter parameter
   * (`channelId`, `id`, or `mine`).
   * @opt_param string onBehalfOfContentOwner Intended exclusively for YouTube
   * content partners and valid only in an [authorized
   * request](https://developers.google.com/youtube/data/guides/authentication).
   * Indicates that the request's authorization credentials identify a YouTube CMS
   * user acting on behalf of the specified content owner, allowing partners that
   * manage multiple channels to authenticate once and access data for linked
   * channels. When combining this parameter with `mine=true`, you must also
   * specify `onBehalfOfContentOwnerChannel`.
   * @opt_param string onBehalfOfContentOwnerChannel Intended exclusively for
   * YouTube content partners and valid only in an [authorized
   * request](https://developers.google.com/youtube/data/guides/authentication).
   * Specifies the YouTube channel ID of the managed channel whose playlists are
   * being retrieved. This parameter can only be used together with
   * `onBehalfOfContentOwner`, and is required when using `onBehalfOfContentOwner`
   * with `mine=true`. Both the authenticating CMS account and the specified
   * channel must be linked to the content owner identified by
   * `onBehalfOfContentOwner`.
   * @opt_param string pageToken Identifies a specific page in the result set to
   * return. In an API response, `nextPageToken` and `prevPageToken` identify
   * other pages that can be retrieved. When filtering by `id`, `pageToken` is
   * still validated and used to populate pagination metadata, but does not
   * paginate the returned `items`.
   * @return PlaylistListResponse
   * @throws \Google\Service\Exception
   */
  public function listPlaylists($part, $optParams = [])
  {
    $params = ['part' => $part];
    $params = array_merge($params, $optParams);
    return $this->call('list', [$params], PlaylistListResponse::class);
  }
  /**
   * Modifies a playlist. For example, you can change a playlist's title,
   * description, or privacy status. In the `Playlist` request body, specify `id`
   * and `snippet.title` (required). You can also set `snippet.description`,
   * `snippet.defaultLanguage`, `status.privacyStatus`, `status.podcastStatus`
   * (enabling requires a square playlist image), and `localizations` (requires
   * `snippet.defaultLanguage` and `localizations` in `part`). Every resource part
   * included in the request body must also be listed in the `part` parameter.
   * Omitting `snippet.description`, `snippet.defaultLanguage`, or `localizations`
   * clears their existing values (including when `localizations` is omitted from
   * `part`). Omitting `status.privacyStatus` or `status.podcastStatus` preserves
   * their existing values. Only standard user playlists (`PL` prefix) and legacy
   * favorites playlists (`FL` prefix) can be updated; other playlist types fail
   * with `400 playlistOperationUnsupported`. For method-specific error responses,
   * see [playlists.update errors](https://developers.google.com/youtube/data/refe
   * rence/rest/v3/errors#playlists_youtube.playlists.update). For code examples,
   * see [playlists.update code snippets](https://developers.google.com/youtube/da
   * ta/code_samples/code_snippets?method=playlists.update). (playlists.update)
   *
   * @param string|array $part Required. Identifies the `playlist` resource
   * properties that the write operation sets as well as the properties that the
   * API response includes. Valid values are `contentDetails`, `id`,
   * `localizations`, `player`, `snippet`, and `status`. You must include
   * `snippet` and any other writable part (`status` or `localizations`) provided
   * in the request body. Omitted `snippet.description`,
   * `snippet.defaultLanguage`, and `localizations` values are cleared, while
   * omitted `status.privacyStatus` and `status.podcastStatus` values are
   * preserved.
   * @param Playlist $postBody
   * @param array $optParams Optional parameters.
   *
   * @opt_param string onBehalfOfContentOwner Intended exclusively for YouTube
   * content partners and valid only in an [authorized
   * request](https://developers.google.com/youtube/data/guides/authentication).
   * Indicates that the request's authorization credentials identify a YouTube CMS
   * user acting on behalf of the specified content owner, allowing partners that
   * manage multiple channels to authenticate once and manage playlists for linked
   * channels.
   * @return Playlist
   * @throws \Google\Service\Exception
   */
  public function update($part, Playlist $postBody, $optParams = [])
  {
    $params = ['part' => $part, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('update', [$params], Playlist::class);
  }
}

// Adding a class alias for backwards compatibility with the previous class name.
class_alias(Playlists::class, 'Google_Service_YouTube_Resource_Playlists');
