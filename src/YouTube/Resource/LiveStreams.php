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

use Google\Service\YouTube\LiveStream;
use Google\Service\YouTube\LiveStreamListResponse;

/**
 * The "liveStreams" collection of methods.
 * Typical usage is:
 *  <code>
 *   $youtubeService = new Google\Service\YouTube(...);
 *   $liveStreams = $youtubeService->liveStreams;
 *  </code>
 */
class LiveStreams extends \Google\Service\Resource
{
  /**
   * Deletes a video stream. A stream can't be deleted if it is bound to an
   * active, pre-live, or persistent broadcast. For method-specific error
   * responses, see [liveStreams.delete errors](https://developers.google.com/yout
   * ube/data/reference/rest/v3/errors#liveStreams_youtube.liveStreams.delete).
   * For code examples, see [liveStreams.delete code snippets](https://developers.
   * google.com/youtube/data/code_samples/code_snippets?method=liveStreams.delete)
   * . (liveStreams.delete)
   *
   * @param string $id Required. Specifies the YouTube live stream ID for the
   * resource to delete.
   * @param array $optParams Optional parameters.
   *
   * @opt_param string onBehalfOfContentOwner This parameter is intended
   * exclusively for YouTube content partners. Indicates that the request's
   * authorization credentials identify a YouTube CMS user who is acting on behalf
   * of the content owner specified in the parameter value. This parameter is
   * intended for YouTube content partners that own and manage many different
   * YouTube channels. It allows content owners to authenticate once and get
   * access to all their video and channel data, without having to provide
   * authentication credentials for each individual channel. The CMS account that
   * the user authenticates with must be linked to the specified YouTube content
   * owner. To target a channel managed by the content owner, also specify
   * `onBehalfOfContentOwnerChannel`; without it, the request targets the
   * authenticated user's own channel.
   * @opt_param string onBehalfOfContentOwnerChannel This parameter can only be
   * used in a properly [authorized
   * request](https://developers.google.com/youtube/data/guides/authentication),
   * and is intended exclusively for YouTube content partners. Specifies the
   * YouTube channel ID of the managed channel for the live stream request.
   * Specify this parameter together with `onBehalfOfContentOwner` to target a
   * channel managed by the content owner. This parameter can only be used with
   * `onBehalfOfContentOwner`, the authenticating CMS account must be linked to
   * that content owner, and the specified channel must be linked to that content
   * owner. This parameter allows content owners to authenticate once and perform
   * actions on behalf of the specified channel without providing authentication
   * credentials for each separate channel.
   * @throws \Google\Service\Exception
   */
  public function delete($id, $optParams = [])
  {
    $params = ['id' => $id];
    $params = array_merge($params, $optParams);
    return $this->call('delete', [$params]);
  }
  /**
   * Creates a video stream. The stream enables you to send your video to YouTube,
   * which can then broadcast the video to your audience. Specify the following
   * properties in the `LiveStream` request body: * **Required:** `snippet.title`,
   * `cdn.frameRate`, `cdn.ingestionType`, and `cdn.resolution`. * **Optional
   * writable properties:** `snippet.description` and `contentDetails.isReusable`
   * (defaults to `true`). Every populated part in the request body must be
   * included in the `part` query parameter. For method-specific error responses,
   * see [liveStreams.insert errors](https://developers.google.com/youtube/data/re
   * ference/rest/v3/errors#liveStreams_youtube.liveStreams.insert). For code
   * examples, see [liveStreams.insert code snippets](https://developers.google.co
   * m/youtube/data/code_samples/code_snippets?method=liveStreams.insert).
   * (liveStreams.insert)
   *
   * @param string|array $part Required. Serves two purposes in this operation: it
   * identifies the properties that the write operation sets as well as the
   * properties that the API response includes. Valid `part` values are `cdn`,
   * `contentDetails`, `id`, `snippet`, and `status`.
   * @param LiveStream $postBody
   * @param array $optParams Optional parameters.
   *
   * @opt_param string onBehalfOfContentOwner This parameter is intended
   * exclusively for YouTube content partners. Indicates that the request's
   * authorization credentials identify a YouTube CMS user who is acting on behalf
   * of the content owner specified in the parameter value. This parameter is
   * intended for YouTube content partners that own and manage many different
   * YouTube channels. It allows content owners to authenticate once and get
   * access to all their video and channel data, without having to provide
   * authentication credentials for each individual channel. The CMS account that
   * the user authenticates with must be linked to the specified YouTube content
   * owner. To target a channel managed by the content owner, also specify
   * `onBehalfOfContentOwnerChannel`; without it, the request targets the
   * authenticated user's own channel.
   * @opt_param string onBehalfOfContentOwnerChannel This parameter can only be
   * used in a properly [authorized
   * request](https://developers.google.com/youtube/data/guides/authentication),
   * and is intended exclusively for YouTube content partners. Specifies the
   * YouTube channel ID of the managed channel for the live stream request.
   * Specify this parameter together with `onBehalfOfContentOwner` to target a
   * channel managed by the content owner. This parameter can only be used with
   * `onBehalfOfContentOwner`, the authenticating CMS account must be linked to
   * that content owner, and the specified channel must be linked to that content
   * owner. This parameter allows content owners to authenticate once and perform
   * actions on behalf of the specified channel without providing authentication
   * credentials for each separate channel.
   * @return LiveStream
   * @throws \Google\Service\Exception
   */
  public function insert($part, LiveStream $postBody, $optParams = [])
  {
    $params = ['part' => $part, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('insert', [$params], LiveStream::class);
  }
  /**
   * Returns a list of video streams that match the API request parameters. For
   * method-specific error responses, see [liveStreams.list errors](https://develo
   * pers.google.com/youtube/data/reference/rest/v3/errors#liveStreams_youtube.liv
   * eStreams.list). For code examples, see [liveStreams.list code snippets](https
   * ://developers.google.com/youtube/data/code_samples/code_snippets?method=liveS
   * treams.list). (liveStreams.listLiveStreams)
   *
   * @param string|array $part Required. Specifies a comma-separated list of one
   * or more `liveStream` resource properties that the API response includes.
   * Valid `part` names are `cdn`, `contentDetails`, `id`, `snippet`, and
   * `status`.
   * @param array $optParams Optional parameters.
   *
   * @opt_param string id Specifies a comma-separated list of YouTube stream IDs
   * that identify the streams to retrieve (up to 50 IDs by default). Specify
   * exactly one filter parameter (`id` or `mine`). Invalid or unauthorized stream
   * IDs are ignored.
   * @opt_param string maxResults Specifies the maximum number of items returned
   * in the result set. Acceptable values are `0` to `50`, inclusive. The default
   * value is `5`. Pagination applies only when using `mine=true`; when filtering
   * by `id`, `maxResults` doesn't cap or paginate the returned streams (except
   * that `maxResults=0` returns an empty list).
   * @opt_param bool mine Set this parameter's value to `true` to retrieve
   * reusable streams owned by the authenticated user. Specify exactly one filter
   * parameter (`id` or `mine`). Setting this parameter to `false` returns an
   * error. Non-reusable streams (`contentDetails.isReusable` set to `false`)
   * aren't returned when using `mine=true`; retrieve them using the `id`
   * parameter instead.
   * @opt_param string onBehalfOfContentOwner This parameter is intended
   * exclusively for YouTube content partners. Indicates that the request's
   * authorization credentials identify a YouTube CMS user who is acting on behalf
   * of the content owner specified in the parameter value. This parameter is
   * intended for YouTube content partners that own and manage many different
   * YouTube channels. It allows content owners to authenticate once and get
   * access to all their video and channel data, without having to provide
   * authentication credentials for each individual channel. The CMS account that
   * the user authenticates with must be linked to the specified YouTube content
   * owner. To target a channel managed by the content owner, also specify
   * `onBehalfOfContentOwnerChannel` (required when using `mine=true`).
   * @opt_param string onBehalfOfContentOwnerChannel This parameter can only be
   * used in a properly [authorized
   * request](https://developers.google.com/youtube/data/guides/authentication),
   * and is intended exclusively for YouTube content partners. Specifies the
   * YouTube channel ID of the managed channel for the live stream request.
   * Specify this parameter together with `onBehalfOfContentOwner` to target a
   * channel managed by the content owner. This parameter can only be used with
   * `onBehalfOfContentOwner`, the authenticating CMS account must be linked to
   * that content owner, and the specified channel must be linked to that content
   * owner. This parameter allows content owners to authenticate once and perform
   * actions on behalf of the specified channel without providing authentication
   * credentials for each separate channel.
   * @opt_param string pageToken Identifies a specific page in the result set that
   * should be returned. In an API response, the `nextPageToken` and
   * `prevPageToken` properties identify other pages that can be retrieved.
   * @return LiveStreamListResponse
   * @throws \Google\Service\Exception
   */
  public function listLiveStreams($part, $optParams = [])
  {
    $params = ['part' => $part];
    $params = array_merge($params, $optParams);
    return $this->call('list', [$params], LiveStreamListResponse::class);
  }
  /**
   * Updates a video stream. If the properties that you want to change can't be
   * updated, create a new stream with the desired settings. Specify the following
   * properties in the `LiveStream` request body: * **Required:** `id` and
   * `snippet.title` (`snippet` must be included in the `part` query parameter). *
   * **Writable properties:** `snippet.title` and `snippet.description`. Omitting
   * `snippet.description` clears its existing value. Both `cdn` and
   * `contentDetails` are optional in the request body. If you include either
   * object (with its corresponding part in `part`), its properties must match the
   * existing stream because `cdn.frameRate`, `cdn.ingestionType`,
   * `cdn.resolution`, and `contentDetails.isReusable` can't be changed after
   * creation. If you include `contentDetails` for a non-reusable stream,
   * explicitly set `contentDetails.isReusable` to `false` because it defaults to
   * `true`. For method-specific error responses, see [liveStreams.update errors](
   * https://developers.google.com/youtube/data/reference/rest/v3/errors#liveStrea
   * ms_youtube.liveStreams.update). For code examples, see [liveStreams.update
   * code snippets](https://developers.google.com/youtube/data/code_samples/code_s
   * nippets?method=liveStreams.update). (liveStreams.update)
   *
   * @param string|array $part Required. Serves two purposes in this operation: it
   * identifies the properties that the write operation sets as well as the
   * properties that the API response includes. Valid `part` values are `cdn`,
   * `contentDetails`, `id`, `snippet`, and `status`. This method overrides the
   * existing values for all mutable properties contained in any parts that the
   * parameter value specifies. If the request body omits a value for a mutable
   * property, the existing value for that property is removed.
   * @param LiveStream $postBody
   * @param array $optParams Optional parameters.
   *
   * @opt_param string onBehalfOfContentOwner This parameter is intended
   * exclusively for YouTube content partners. Indicates that the request's
   * authorization credentials identify a YouTube CMS user who is acting on behalf
   * of the content owner specified in the parameter value. This parameter is
   * intended for YouTube content partners that own and manage many different
   * YouTube channels. It allows content owners to authenticate once and get
   * access to all their video and channel data, without having to provide
   * authentication credentials for each individual channel. The CMS account that
   * the user authenticates with must be linked to the specified YouTube content
   * owner. To target a channel managed by the content owner, also specify
   * `onBehalfOfContentOwnerChannel`; without it, the request targets the
   * authenticated user's own channel.
   * @opt_param string onBehalfOfContentOwnerChannel This parameter can only be
   * used in a properly [authorized
   * request](https://developers.google.com/youtube/data/guides/authentication),
   * and is intended exclusively for YouTube content partners. Specifies the
   * YouTube channel ID of the managed channel for the live stream request.
   * Specify this parameter together with `onBehalfOfContentOwner` to target a
   * channel managed by the content owner. This parameter can only be used with
   * `onBehalfOfContentOwner`, the authenticating CMS account must be linked to
   * that content owner, and the specified channel must be linked to that content
   * owner. This parameter allows content owners to authenticate once and perform
   * actions on behalf of the specified channel without providing authentication
   * credentials for each separate channel.
   * @return LiveStream
   * @throws \Google\Service\Exception
   */
  public function update($part, LiveStream $postBody, $optParams = [])
  {
    $params = ['part' => $part, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('update', [$params], LiveStream::class);
  }
}

// Adding a class alias for backwards compatibility with the previous class name.
class_alias(LiveStreams::class, 'Google_Service_YouTube_Resource_LiveStreams');
