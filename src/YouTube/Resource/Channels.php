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

use Google\Service\YouTube\Channel;
use Google\Service\YouTube\ChannelListResponse;

/**
 * The "channels" collection of methods.
 * Typical usage is:
 *  <code>
 *   $youtubeService = new Google\Service\YouTube(...);
 *   $channels = $youtubeService->channels;
 *  </code>
 */
class Channels extends \Google\Service\Resource
{
  /**
   * Returns a collection of zero or more `channel` resources that match the
   * request criteria. **Filters:** Every request must specify exactly one of the
   * following filter parameters: `forHandle`, `forUsername`, `id`, `managedByMe`,
   * or `mine`. Omitting a filter or combining multiple filters returns an HTTP
   * 400 error. **Authorization:** Public channel data retrieved with the `id`,
   * `forHandle`, or `forUsername` filter doesn't require authorization unless you
   * request `part=auditDetails`. Requests that use `mine`, `managedByMe`, or
   * `onBehalfOfContentOwner` require OAuth 2.0 authorization. Requesting
   * `part=auditDetails` requires an OAuth 2.0 token with the
   * `https://www.googleapis.com/auth/youtubepartner-channel-audit` scope. If the
   * request specifies parts other than `id` and `auditDetails`, the token must
   * also include either the `https://www.googleapis.com/auth/youtube.readonly` or
   * `https://www.googleapis.com/auth/youtubepartner` scope. The channel owner
   * grants access during the audit process, and that access is revoked either
   * when an audit decision is made or two weeks after authorization. See the
   * [channels.list errors](https://developers.google.com/youtube/data/reference/r
   * est/v3/errors#channels_youtube.channels.list) reference for error messages
   * this method returns. For code examples, see [channels.list code snippets](htt
   * ps://developers.google.com/youtube/data/code_samples/code_snippets?method=cha
   * nnels.list). (channels.listChannels)
   *
   * @param string|array $part Required. Specifies a comma-separated list of one
   * or more `channel` resource properties that the API response includes. If the
   * parameter identifies a property that contains child properties, the child
   * properties are included in the response. For example, in a `channel`
   * resource, the `contentDetails` property contains other properties, such as
   * `uploads`. As such, if you set `part=contentDetails`, the API response also
   * contains all of those nested properties. Valid part values are
   * `auditDetails`, `brandingSettings`, `contentDetails`, `contentOwnerDetails`,
   * `id`, `localizations`, `snippet`, `statistics`, `status`, and `topicDetails`.
   * @param array $optParams Optional parameters.
   *
   * @opt_param string categoryId Deprecated: This parameter isn't supported.
   * @opt_param string forHandle Specifies a YouTube handle, thereby requesting
   * the channel associated with that handle. The string can optionally begin with
   * the `@` symbol. For example, specify `GoogleDevelopers` or
   * `@GoogleDevelopers` for the Google for Developers channel.
   * @opt_param string forUsername Specifies a YouTube username, thereby
   * requesting the channel associated with that username.
   * @opt_param string hl Instructs the API to return localized resource metadata
   * for a specific application language that the YouTube website supports. The
   * API returns the localized metadata in `snippet.localized`. If no localization
   * exists for the specified language, the API falls back to
   * `snippet.defaultLanguage`. The parameter value must be a language code
   * included in the list returned by the [`i18nLanguages.list`](https://developer
   * s.google.com/youtube/data/reference/rest/v3/i18nLanguages/list) method of the
   * [`i18nLanguages`](https://developers.google.com/youtube/data/reference/rest/v
   * 3/i18nLanguages) resource (for example, `en_US` or `es_MX`).
   * @opt_param string id Specifies a comma-separated list of the YouTube channel
   * ID(s) for the resource(s) that are being retrieved. A single request can
   * specify up to 50 channel IDs.
   * @opt_param bool managedByMe Indicates whether to return only channels managed
   * by the authenticated YouTube content owner. This parameter is intended only
   * for YouTube content partners, and you must also set the
   * `onBehalfOfContentOwner` parameter.
   * @opt_param string maxResults Specifies the maximum number of items that
   * should be returned in the result set. Acceptable values are `0` to `50`,
   * inclusive. The default value is `5`.
   * @opt_param bool mine Indicates whether to return only channels owned by the
   * authenticated user. Set this parameter to `true` to instruct the API to only
   * return channels owned by the authenticated user.
   * @opt_param bool mySubscribers Return the channels subscribed to the
   * authenticated user
   * @opt_param string onBehalfOfContentOwner Indicates that the request's
   * authorization credentials identify a YouTube CMS user who is acting on behalf
   * of the content owner specified in the parameter value. This parameter is
   * intended exclusively for YouTube content partners that own and manage many
   * different YouTube channels. It allows content owners to authenticate once and
   * access all their video and channel data, without having to provide
   * authentication credentials for each individual channel. You must use OAuth
   * 2.0 authorization when setting this parameter, and the CMS account that the
   * user authenticates with must be linked to the specified YouTube content
   * owner. This parameter can't be combined with the `mine` filter, and is
   * intended for use with the `id` and `managedByMe` filters.
   * @opt_param string pageToken Identifies a specific page in the result set that
   * should be returned. In an API response, the `nextPageToken` property
   * identifies the next page that can be retrieved.
   * @return ChannelListResponse
   * @throws \Google\Service\Exception
   */
  public function listChannels($part, $optParams = [])
  {
    $params = ['part' => $part];
    $params = array_merge($params, $optParams);
    return $this->call('list', [$params], ChannelListResponse::class);
  }
  /**
   * Modifies a channel's metadata, including `brandingSettings`, `localizations`,
   * and `status`. Requires OAuth 2.0 authorization. **Request body properties:**
   * Include `id` in the request body to identify the channel being updated, along
   * with any writable properties for the parts listed in the `part` parameter: *
   * `id` (required) * `brandingSettings.channel.country` *
   * `brandingSettings.channel.defaultLanguage` *
   * `brandingSettings.channel.description` * `brandingSettings.channel.keywords`
   * * `brandingSettings.channel.trackingAnalyticsAccountId` *
   * `brandingSettings.channel.unsubscribedTrailer` * `localizations.(key).title`
   * * `localizations.(key).description` * `status.selfDeclaredMadeForKids` When
   * `part` includes `brandingSettings`, the API overwrites all existing values
   * for writable `brandingSettings.channel` properties. Omitting a writable
   * property clears its existing value, except omitting
   * `brandingSettings.channel.defaultLanguage` sets the default language to
   * `"en"`. The API ignores values supplied for `brandingSettings.channel.title`.
   * It ignores `brandingSettings.image` only when accompanied by
   * `brandingSettings.channel` properties; a `part=brandingSettings` request with
   * only `brandingSettings.image` returns an HTTP 400 error. Use [`channelBanners
   * .insert`](https://developers.google.com/youtube/data/reference/rest/v3/channe
   * lBanners/insert) to update the channel banner directly. See the
   * [channels.update errors](https://developers.google.com/youtube/data/reference
   * /rest/v3/errors#channels_youtube.channels.update) reference for error
   * messages this method returns. For code examples, see [channels.update code sn
   * ippets](https://developers.google.com/youtube/data/code_samples/code_snippets
   * ?method=channels.update). (channels.update)
   *
   * @param string|array $part Required. Serves two purposes in this operation: it
   * identifies the properties that the write operation sets as well as the
   * properties that the API response includes. The API allows the parameter value
   * to include `brandingSettings`, `localizations`, `status`, and `id`. You must
   * update `brandingSettings` in a separate request; it can't be combined with
   * other updatable parts in a single request. You can combine `localizations`
   * and `status` in the same request. Each updatable part listed in this
   * parameter must also be included in the request body, and every updatable part
   * present in the request body must be listed in this parameter. This method
   * overrides existing values for all mutable properties contained in the
   * specified parts.
   * @param Channel $postBody
   * @param array $optParams Optional parameters.
   *
   * @opt_param string onBehalfOfContentOwner Indicates that the authenticated
   * user is acting on behalf of the content owner specified in the parameter
   * value. This parameter is intended exclusively for YouTube content partners
   * that own and manage many different YouTube channels. It allows content owners
   * to authenticate once and access all their video and channel data, without
   * having to provide authentication credentials for each individual channel. You
   * must use OAuth 2.0 authorization when setting this parameter, and the actual
   * CMS account that the user authenticates with must be linked to the specified
   * YouTube content owner. If this parameter is omitted, a request authenticated
   * with credentials for a CMS content owner user acting on a managed channel
   * executes under the authenticated user's direct context and returns an HTTP
   * 403 Forbidden error.
   * @return Channel
   * @throws \Google\Service\Exception
   */
  public function update($part, Channel $postBody, $optParams = [])
  {
    $params = ['part' => $part, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('update', [$params], Channel::class);
  }
}

// Adding a class alias for backwards compatibility with the previous class name.
class_alias(Channels::class, 'Google_Service_YouTube_Resource_Channels');
