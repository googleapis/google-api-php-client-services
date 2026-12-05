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

use Google\Service\YouTube\ChannelSection;
use Google\Service\YouTube\ChannelSectionListResponse;

/**
 * The "channelSections" collection of methods.
 * Typical usage is:
 *  <code>
 *   $youtubeService = new Google\Service\YouTube(...);
 *   $channelSections = $youtubeService->channelSections;
 *  </code>
 */
class ChannelSections extends \Google\Service\Resource
{
  /**
   * Deletes a channel section. For method-specific error responses, see
   * [channelSections.delete errors](https://developers.google.com/youtube/data/re
   * ference/rest/v3/errors#channelSections_youtube.channelSections.delete). For
   * code examples, see [channelSections.delete code snippets](https://developers.
   * google.com/youtube/data/code_samples/code_snippets?method=channelSections.del
   * ete). (channelSections.delete)
   *
   * @param string $id Required. Specifies the ID that uniquely identifies the
   * channel section to delete. In a `channelSection` resource, the `id` property
   * specifies the section's ID.
   * @param array $optParams Optional parameters.
   *
   * @opt_param string onBehalfOfContentOwner This parameter can only be used in a
   * properly [authorized
   * request](https://developers.google.com/youtube/data/guides/authentication),
   * and is intended exclusively for YouTube content partners. The
   * `onBehalfOfContentOwner` parameter indicates that the request's authorization
   * credentials identify a YouTube CMS user who is acting on behalf of the
   * content owner specified in the parameter value. This parameter is intended
   * for YouTube content partners that own and manage many different YouTube
   * channels. It allows content owners to authenticate once and get access to all
   * their video and channel data, without having to provide authentication
   * credentials for each individual channel. The CMS account that the user
   * authenticates with must be linked to the specified YouTube content owner.
   * @throws \Google\Service\Exception
   */
  public function delete($id, $optParams = [])
  {
    $params = ['id' => $id];
    $params = array_merge($params, $optParams);
    return $this->call('delete', [$params]);
  }
  /**
   * Adds a channel section to the authenticated user's channel. A channel can
   * create a maximum of 10 channel sections. In the request body, provide a
   * `channelSection` resource. You must specify `snippet.type`. Depending on
   * `snippet.type`, you must also specify `contentDetails.playlists` (for
   * `singlePlaylist` or `multiplePlaylists`) or `contentDetails.channels` (for
   * `multipleChannels`), and you should specify `snippet.title` (for
   * `multiplePlaylists` or `multipleChannels`). You can set values for
   * `snippet.type`, `snippet.title`, `snippet.position`,
   * `contentDetails.playlists`, and `contentDetails.channels`. For method-
   * specific error responses, see [channelSections.insert errors](https://develop
   * ers.google.com/youtube/data/reference/rest/v3/errors#channelSections_youtube.
   * channelSections.insert). For code examples, see [channelSections.insert code
   * snippets](https://developers.google.com/youtube/data/code_samples/code_snippe
   * ts?method=channelSections.insert). (channelSections.insert)
   *
   * @param string|array $part Required. Serves two purposes in this operation:
   * identifies the properties that the write operation sets and the properties
   * that the API response includes. Valid values are `contentDetails`, `id`, and
   * `snippet`. You must include `snippet`, and you must also include
   * `contentDetails` when `snippet.type` is `singlePlaylist`,
   * `multiplePlaylists`, or `multipleChannels`.
   * @param ChannelSection $postBody
   * @param array $optParams Optional parameters.
   *
   * @opt_param string onBehalfOfContentOwner This parameter can only be used in a
   * properly [authorized
   * request](https://developers.google.com/youtube/data/guides/authentication),
   * and is intended exclusively for YouTube content partners. The
   * `onBehalfOfContentOwner` parameter indicates that the request's authorization
   * credentials identify a YouTube CMS user who is acting on behalf of the
   * content owner specified in the parameter value. This parameter is intended
   * for YouTube content partners that own and manage many different YouTube
   * channels. It allows content owners to authenticate once and get access to all
   * their video and channel data, without having to provide authentication
   * credentials for each individual channel. The CMS account that the user
   * authenticates with must be linked to the specified YouTube content owner. To
   * add a channel section to a channel managed by the content owner, also specify
   * the `onBehalfOfContentOwnerChannel` parameter.
   * @opt_param string onBehalfOfContentOwnerChannel This parameter can only be
   * used in a properly [authorized
   * request](https://developers.google.com/youtube/data/guides/authentication),
   * and is intended exclusively for YouTube content partners. The
   * `onBehalfOfContentOwnerChannel` parameter specifies the YouTube channel ID of
   * the channel to which the channel section is being added. Specify this
   * parameter together with `onBehalfOfContentOwner` to target a channel managed
   * by the content owner; without it, the request targets the authenticated
   * user's own channel. This parameter can only be used with
   * `onBehalfOfContentOwner`, the authenticating CMS account must be linked to
   * that content owner, and the specified channel must be linked to that content
   * owner. This parameter allows content owners to authenticate once and perform
   * actions on behalf of the specified channel without providing authentication
   * credentials for each separate channel.
   * @return ChannelSection
   * @throws \Google\Service\Exception
   */
  public function insert($part, ChannelSection $postBody, $optParams = [])
  {
    $params = ['part' => $part, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('insert', [$params], ChannelSection::class);
  }
  /**
   * Returns a list of `channelSection` resources that match the API request
   * criteria. Requests that use the `channelId` or `id` filter don't require
   * OAuth 2.0 authorization for public channels. Requests that use `mine=true` or
   * `onBehalfOfContentOwner` require authorization. For method-specific error
   * responses, see [channelSections.list errors](https://developers.google.com/yo
   * utube/data/reference/rest/v3/errors#channelSections_youtube.channelSections.l
   * ist). For code examples, see [channelSections.list code snippets](https://dev
   * elopers.google.com/youtube/data/code_samples/code_snippets?method=channelSect
   * ions.list). (channelSections.listChannelSections)
   *
   * @param string|array $part Required. Specifies a comma-separated list of one
   * or more `channelSection` resource properties that the API response includes.
   * If the parameter identifies a property that contains child properties, the
   * child properties are included in the response. For example, in a
   * `channelSection` resource, the `snippet` property contains properties such as
   * a display title for the section. Setting `part=snippet` returns all of those
   * nested properties. Valid values are `contentDetails`, `id`, and `snippet`.
   * @param array $optParams Optional parameters.
   *
   * @opt_param string channelId Specifies a YouTube channel ID to retrieve only
   * that channel's sections. Specify exactly one filter parameter (`channelId`,
   * `id`, or `mine`). Requests that specify `channelId` don't require OAuth 2.0
   * authorization for public channels.
   * @opt_param string hl Deprecated: Previously supported retrieving localized
   * metadata for a channel section, which is no longer supported in YouTube
   * Studio or the YouTube app. When set, the API still validates the value as a
   * supported language code but ignores it when building the response.
   * @opt_param string id Specifies a comma-separated list of IDs that uniquely
   * identify the `channelSection` resources to retrieve (up to 50 IDs by
   * default). Specify exactly one filter parameter (`channelId`, `id`, or
   * `mine`). Requests that specify `id` don't require OAuth 2.0 authorization for
   * public channels.
   * @opt_param bool mine Set this parameter's value to `true` to retrieve a feed
   * of the channel sections associated with the authenticated user's YouTube
   * channel. Requires OAuth 2.0 authorization and can't be combined with
   * `onBehalfOfContentOwner`. Specify exactly one filter parameter (`channelId`,
   * `id`, or `mine`).
   * @opt_param string onBehalfOfContentOwner This parameter can only be used in a
   * properly [authorized
   * request](https://developers.google.com/youtube/data/guides/authentication),
   * and is intended exclusively for YouTube content partners. The
   * `onBehalfOfContentOwner` parameter indicates that the request's authorization
   * credentials identify a YouTube CMS user who is acting on behalf of the
   * content owner specified in the parameter value. This parameter is intended
   * for YouTube content partners that own and manage many different YouTube
   * channels. It allows content owners to authenticate once and get access to all
   * their video and channel data, without having to provide authentication
   * credentials for each individual channel. The CMS account that the user
   * authenticates with must be linked to the specified YouTube content owner.
   * This parameter can't be combined with `mine=true`.
   * @return ChannelSectionListResponse
   * @throws \Google\Service\Exception
   */
  public function listChannelSections($part, $optParams = [])
  {
    $params = ['part' => $part];
    $params = array_merge($params, $optParams);
    return $this->call('list', [$params], ChannelSectionListResponse::class);
  }
  /**
   * Updates a channel section. In the request body, provide a `channelSection`
   * resource. You must specify `id` and `snippet.type`. Depending on
   * `snippet.type`, you must also specify `contentDetails.playlists` (for
   * `singlePlaylist` or `multiplePlaylists`) or `contentDetails.channels` (for
   * `multipleChannels`), and you should specify `snippet.title` (for
   * `multiplePlaylists` or `multipleChannels`). You can set values for
   * `snippet.type`, `snippet.title`, `snippet.position`,
   * `contentDetails.playlists`, and `contentDetails.channels`. Omitting
   * `snippet.title` clears the section's existing title. Omitting
   * `contentDetails.playlists` or `contentDetails.channels` doesn't preserve
   * existing values, so you must still provide them when required by
   * `snippet.type`. Omitting `snippet.position` preserves the section's existing
   * position. For method-specific error responses, see [channelSections.update er
   * rors](https://developers.google.com/youtube/data/reference/rest/v3/errors#cha
   * nnelSections_youtube.channelSections.update). For code examples, see
   * [channelSections.update code snippets](https://developers.google.com/youtube/
   * data/code_samples/code_snippets?method=channelSections.update).
   * (channelSections.update)
   *
   * @param string|array $part Required. Serves two purposes in this operation:
   * identifies the properties that the write operation sets and the properties
   * that the API response includes. Valid values are `contentDetails`, `id`, and
   * `snippet`. You must include `snippet`, and you must also include
   * `contentDetails` when `snippet.type` is `singlePlaylist`,
   * `multiplePlaylists`, or `multipleChannels`.
   * @param ChannelSection $postBody
   * @param array $optParams Optional parameters.
   *
   * @opt_param string onBehalfOfContentOwner This parameter can only be used in a
   * properly [authorized
   * request](https://developers.google.com/youtube/data/guides/authentication),
   * and is intended exclusively for YouTube content partners. The
   * `onBehalfOfContentOwner` parameter indicates that the request's authorization
   * credentials identify a YouTube CMS user who is acting on behalf of the
   * content owner specified in the parameter value. This parameter is intended
   * for YouTube content partners that own and manage many different YouTube
   * channels. It allows content owners to authenticate once and get access to all
   * their video and channel data, without having to provide authentication
   * credentials for each individual channel. The CMS account that the user
   * authenticates with must be linked to the specified YouTube content owner.
   * @return ChannelSection
   * @throws \Google\Service\Exception
   */
  public function update($part, ChannelSection $postBody, $optParams = [])
  {
    $params = ['part' => $part, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('update', [$params], ChannelSection::class);
  }
}

// Adding a class alias for backwards compatibility with the previous class name.
class_alias(ChannelSections::class, 'Google_Service_YouTube_Resource_ChannelSections');
