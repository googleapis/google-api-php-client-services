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

use Google\Service\YouTube\Cuepoint;
use Google\Service\YouTube\LiveBroadcast;
use Google\Service\YouTube\LiveBroadcastListResponse;

/**
 * The "liveBroadcasts" collection of methods.
 * Typical usage is:
 *  <code>
 *   $youtubeService = new Google\Service\YouTube(...);
 *   $liveBroadcasts = $youtubeService->liveBroadcasts;
 *  </code>
 */
class LiveBroadcasts extends \Google\Service\Resource
{
  /**
   * Binds a YouTube broadcast to a stream or removes an existing binding between
   * a broadcast and a stream. A broadcast can bind to only one stream at a time,
   * while a stream can bind to multiple broadcasts. For method-specific error
   * responses, see [liveBroadcasts.bind errors](https://developers.google.com/you
   * tube/data/reference/rest/v3/errors#liveBroadcasts_youtube.liveBroadcasts.bind
   * ). For code examples, see [liveBroadcasts.bind code snippets](https://develop
   * ers.google.com/youtube/data/code_samples/code_snippets?method=liveBroadcasts.
   * bind). (liveBroadcasts.bind)
   *
   * @param string $id Required. Unique ID of the YouTube live broadcast to bind
   * or unbind.
   * @param string|array $part Required. A comma-separated list of one or more
   * `liveBroadcast` resource properties that the API response includes. Valid
   * values are `id`, `snippet`, `contentDetails`, `monetizationDetails`,
   * `status`, and `statistics`.
   * @param array $optParams Optional parameters.
   *
   * @opt_param string onBehalfOfContentOwner Intended exclusively for YouTube
   * content partners and valid only in an [authorized
   * request](https://developers.google.com/youtube/data/guides/authentication).
   * Indicates that the request's authorization credentials identify a YouTube CMS
   * user acting on behalf of the specified content owner, allowing partners that
   * manage multiple channels to authenticate once and access data for linked
   * channels. The CMS account must be linked to the specified YouTube content
   * owner.
   * @opt_param string onBehalfOfContentOwnerChannel Intended exclusively for
   * YouTube content partners and valid only in an [authorized
   * request](https://developers.google.com/youtube/data/guides/authentication).
   * Specifies the YouTube channel ID of the channel to act on behalf of for this
   * broadcast request. Required whenever `onBehalfOfContentOwner` is set, and
   * usable only in conjunction with that parameter. The CMS account must be
   * linked to the content owner specified by `onBehalfOfContentOwner`, and that
   * content owner must link the channel specified by
   * `onBehalfOfContentOwnerChannel`.
   * @opt_param string streamId Unique ID of the stream to bind to the broadcast.
   * If omitted, removes any existing stream binding from the broadcast.
   * @return LiveBroadcast
   * @throws \Google\Service\Exception
   */
  public function bind($id, $part, $optParams = [])
  {
    $params = ['id' => $id, 'part' => $part];
    $params = array_merge($params, $optParams);
    return $this->call('bind', [$params], LiveBroadcast::class);
  }
  /**
   * Deletes a broadcast. If successful, this method returns an HTTP `204 No
   * Content` response with an empty body. For method-specific error responses,
   * see [liveBroadcasts.delete errors](https://developers.google.com/youtube/data
   * /reference/rest/v3/errors#liveBroadcasts_youtube.liveBroadcasts.delete). For
   * code examples, see [liveBroadcasts.delete code snippets](https://developers.g
   * oogle.com/youtube/data/code_samples/code_snippets?method=liveBroadcasts.delet
   * e). (liveBroadcasts.delete)
   *
   * @param string $id Required. Unique ID of the YouTube live broadcast to
   * delete.
   * @param array $optParams Optional parameters.
   *
   * @opt_param string onBehalfOfContentOwner Intended exclusively for YouTube
   * content partners and valid only in an [authorized
   * request](https://developers.google.com/youtube/data/guides/authentication).
   * Indicates that the request's authorization credentials identify a YouTube CMS
   * user acting on behalf of the specified content owner, allowing partners that
   * manage multiple channels to authenticate once and access data for linked
   * channels. The CMS account must be linked to the specified YouTube content
   * owner.
   * @opt_param string onBehalfOfContentOwnerChannel Intended exclusively for
   * YouTube content partners and valid only in an [authorized
   * request](https://developers.google.com/youtube/data/guides/authentication).
   * Specifies the YouTube channel ID of the channel to act on behalf of for this
   * broadcast request. Required whenever `onBehalfOfContentOwner` is set, and
   * usable only in conjunction with that parameter. The CMS account must be
   * linked to the content owner specified by `onBehalfOfContentOwner`, and that
   * content owner must link the channel specified by
   * `onBehalfOfContentOwnerChannel`.
   * @throws \Google\Service\Exception
   */
  public function delete($id, $optParams = [])
  {
    $params = ['id' => $id];
    $params = array_merge($params, $optParams);
    return $this->call('delete', [$params]);
  }
  /**
   * Creates a broadcast. In the `LiveBroadcast` request body, specify values for
   * the required properties `snippet.title`, `snippet.scheduledStartTime`, and
   * `status.privacyStatus`. You can also set `snippet.description`,
   * `snippet.categoryId`, `snippet.scheduledEndTime`,
   * `status.selfDeclaredMadeForKids`, and writable `contentDetails` properties.
   * Omitted optional properties are assigned default values (for example,
   * `contentDetails.enableEmbed`, `contentDetails.enableDvr`, and
   * `contentDetails.recordFromStart` default to `true`, while
   * `contentDetails.enableAutoStart` and `contentDetails.enableAutoStop` default
   * to `false`). For method-specific error responses, see [liveBroadcasts.insert
   * errors](https://developers.google.com/youtube/data/reference/rest/v3/errors#l
   * iveBroadcasts_youtube.liveBroadcasts.insert). For code examples, see
   * [liveBroadcasts.insert code snippets](https://developers.google.com/youtube/d
   * ata/code_samples/code_snippets?method=liveBroadcasts.insert).
   * (liveBroadcasts.insert)
   *
   * @param string|array $part Required. Identifies the properties that the write
   * operation sets as well as the properties that the API response includes.
   * Settable parts are `contentDetails`, `snippet`, and `status`. Response parts
   * are `contentDetails`, `id`, `monetizationDetails`, `snippet`, `statistics`,
   * and `status`.
   * @param LiveBroadcast $postBody
   * @param array $optParams Optional parameters.
   *
   * @opt_param string onBehalfOfContentOwner Intended exclusively for YouTube
   * content partners and valid only in an [authorized
   * request](https://developers.google.com/youtube/data/guides/authentication).
   * Indicates that the request's authorization credentials identify a YouTube CMS
   * user acting on behalf of the specified content owner, allowing partners that
   * manage multiple channels to authenticate once and access data for linked
   * channels. The CMS account must be linked to the specified YouTube content
   * owner.
   * @opt_param string onBehalfOfContentOwnerChannel Intended exclusively for
   * YouTube content partners and valid only in an [authorized
   * request](https://developers.google.com/youtube/data/guides/authentication).
   * Specifies the YouTube channel ID of the channel to act on behalf of for this
   * broadcast request. Required whenever `onBehalfOfContentOwner` is set, and
   * usable only in conjunction with that parameter. The CMS account must be
   * linked to the content owner specified by `onBehalfOfContentOwner`, and that
   * content owner must link the channel specified by
   * `onBehalfOfContentOwnerChannel`.
   * @return LiveBroadcast
   * @throws \Google\Service\Exception
   */
  public function insert($part, LiveBroadcast $postBody, $optParams = [])
  {
    $params = ['part' => $part, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('insert', [$params], LiveBroadcast::class);
  }
  /**
   * Inserts an ad cuepoint into a broadcast, replacing the Content-Owner-only [`l
   * iveCuepoints.insert`](https://developers.google.com/youtube/partner/reference
   * /rest/v1/liveCuepoints/insert) method without requiring Content Owner
   * authorization. In the `Cuepoint` request body, `cueType` is required
   * (`cueTypeAd`), and `durationSecs`, `insertionOffsetTimeMs`, and `walltimeMs`
   * are optional (`insertionOffsetTimeMs` and `walltimeMs` are mutually
   * exclusive). For method-specific error responses, see
   * [liveBroadcasts.insertCuepoint errors](https://developers.google.com/youtube/
   * data/reference/rest/v3/errors#liveBroadcasts_youtube.liveBroadcasts.insertCue
   * point). (liveBroadcasts.insertCuepoint)
   *
   * @param Cuepoint $postBody
   * @param array $optParams Optional parameters.
   *
   * @opt_param string id Required. Unique ID of the broadcast into which the
   * cuepoint is inserted.
   * @opt_param string onBehalfOfContentOwner Intended exclusively for YouTube
   * content partners and valid only in an [authorized
   * request](https://developers.google.com/youtube/data/guides/authentication).
   * Indicates that the request's authorization credentials identify a YouTube CMS
   * user acting on behalf of the specified content owner, allowing partners that
   * manage multiple channels to authenticate once and access data for linked
   * channels. The CMS account must be linked to the specified YouTube content
   * owner.
   * @opt_param string onBehalfOfContentOwnerChannel Intended exclusively for
   * YouTube content partners and valid only in an [authorized
   * request](https://developers.google.com/youtube/data/guides/authentication).
   * Specifies the YouTube channel ID of the channel to act on behalf of for this
   * broadcast request. Required whenever `onBehalfOfContentOwner` is set, and
   * usable only in conjunction with that parameter. The CMS account must be
   * linked to the content owner specified by `onBehalfOfContentOwner`, and that
   * content owner must link the channel specified by
   * `onBehalfOfContentOwnerChannel`.
   * @opt_param string part The *part* parameter specifies a comma-separated list
   * of one or more liveBroadcast resource properties that the API response will
   * include. The part names that you can include in the parameter value are id,
   * snippet, contentDetails, and status.
   * @return Cuepoint
   * @throws \Google\Service\Exception
   */
  public function insertCuepoint(Cuepoint $postBody, $optParams = [])
  {
    $params = ['postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('insertCuepoint', [$params], Cuepoint::class);
  }
  /**
   * Returns a list of YouTube broadcasts that match the API request parameters.
   * For method-specific error responses, see [liveBroadcasts.list errors](https:/
   * /developers.google.com/youtube/data/reference/rest/v3/errors#liveBroadcasts_y
   * outube.liveBroadcasts.list). For code examples, see [liveBroadcasts.list code
   * snippets](https://developers.google.com/youtube/data/code_samples/code_snippe
   * ts?method=liveBroadcasts.list). (liveBroadcasts.listLiveBroadcasts)
   *
   * @param string|array $part Required. A comma-separated list of one or more
   * `liveBroadcast` resource properties that the API response includes. Valid
   * values are `id`, `snippet`, `contentDetails`, `monetizationDetails`,
   * `status`, and `statistics`.
   * @param array $optParams Optional parameters.
   *
   * @opt_param string broadcastStatus Filters results to broadcasts with the
   * specified status. You must specify exactly one filter parameter per request
   * (`broadcastStatus`, `id`, or `mine`). Valid values are `active` (live
   * broadcasts), `all` (all broadcasts), `completed` (ended broadcasts), and
   * `upcoming` (broadcasts that haven't started).
   * @opt_param string broadcastType Filters results to broadcasts of the
   * specified type. The default value is `event`. Valid values are `all` (behaves
   * identically to `event`), `event` (event broadcasts), and `persistent`
   * (returns empty results because the Stream Now workflow is deprecated).
   * @opt_param string id A comma-separated list of YouTube broadcast IDs to
   * retrieve. You must specify exactly one filter parameter per request
   * (`broadcastStatus`, `id`, or `mine`).
   * @opt_param string maxResults The maximum number of items that should be
   * returned in the result set. Acceptable values are `0` to `50`, inclusive. The
   * default value is `5`. Applies only to `broadcastStatus` and `mine` queries;
   * `id` lookups return all matching broadcasts without capping or pagination.
   * @opt_param bool mine Set to `true` to retrieve only broadcasts owned by the
   * authenticated user. You must specify exactly one filter parameter per request
   * (`broadcastStatus`, `id`, or `mine`).
   * @opt_param string onBehalfOfContentOwner Intended exclusively for YouTube
   * content partners and valid only in an [authorized
   * request](https://developers.google.com/youtube/data/guides/authentication).
   * Indicates that the request's authorization credentials identify a YouTube CMS
   * user acting on behalf of the specified content owner, allowing partners that
   * manage multiple channels to authenticate once and access data for linked
   * channels. The CMS account must be linked to the specified YouTube content
   * owner.
   * @opt_param string onBehalfOfContentOwnerChannel Intended exclusively for
   * YouTube content partners and valid only in an [authorized
   * request](https://developers.google.com/youtube/data/guides/authentication).
   * Specifies the YouTube channel ID of the channel to act on behalf of for this
   * broadcast request. Required whenever `onBehalfOfContentOwner` is set, and
   * usable only in conjunction with that parameter. The CMS account must be
   * linked to the content owner specified by `onBehalfOfContentOwner`, and that
   * content owner must link the channel specified by
   * `onBehalfOfContentOwnerChannel`.
   * @opt_param string pageToken Identifies a specific page in the result set that
   * should be returned. In an API response, the `nextPageToken` and
   * `prevPageToken` properties identify other pages that can be retrieved.
   * Applies only to `broadcastStatus` and `mine` queries; `id` lookups return all
   * matching broadcasts without pagination.
   * @return LiveBroadcastListResponse
   * @throws \Google\Service\Exception
   */
  public function listLiveBroadcasts($part, $optParams = [])
  {
    $params = ['part' => $part];
    $params = array_merge($params, $optParams);
    return $this->call('list', [$params], LiveBroadcastListResponse::class);
  }
  /**
   * Changes the status of a YouTube live broadcast and initiates any processes
   * associated with the new status. Verify that the bound stream's [`status.strea
   * mStatus`](https://developers.google.com/youtube/data/reference/rest/v3/liveSt
   * reams#LiveStream.FIELDS.status) property is `active` before moving a
   * broadcast to the `testing` or `live` state. For method-specific error
   * responses, see [liveBroadcasts.transition errors](https://developers.google.c
   * om/youtube/data/reference/rest/v3/errors#liveBroadcasts_youtube.liveBroadcast
   * s.transition). For code examples, see [liveBroadcasts.transition code snippet
   * s](https://developers.google.com/youtube/data/code_samples/code_snippets?meth
   * od=liveBroadcasts.transition). (liveBroadcasts.transition)
   *
   * @param string $broadcastStatus Required. The status to assign to the
   * broadcast. Valid values are `complete` (the broadcast is over and YouTube
   * stops transmitting video), `live` (the broadcast is visible to its audience),
   * and `testing` (start testing the broadcast; YouTube transmits video to the
   * monitor stream, valid only when
   * `contentDetails.monitorStream.enableMonitorStream` is `true`). Before
   * changing status to `testing` or `live`, verify that the bound stream's
   * `status.streamStatus` is `active`.
   * @param string $id Required. Unique ID of the broadcast whose status you are
   * changing.
   * @param string|array $part Required. A comma-separated list of one or more
   * `liveBroadcast` resource properties that the API response includes. Valid
   * values are `id`, `snippet`, `contentDetails`, `monetizationDetails`,
   * `status`, and `statistics`.
   * @param array $optParams Optional parameters.
   *
   * @opt_param string onBehalfOfContentOwner Intended exclusively for YouTube
   * content partners and valid only in an [authorized
   * request](https://developers.google.com/youtube/data/guides/authentication).
   * Indicates that the request's authorization credentials identify a YouTube CMS
   * user acting on behalf of the specified content owner, allowing partners that
   * manage multiple channels to authenticate once and access data for linked
   * channels. The CMS account must be linked to the specified YouTube content
   * owner.
   * @opt_param string onBehalfOfContentOwnerChannel Intended exclusively for
   * YouTube content partners and valid only in an [authorized
   * request](https://developers.google.com/youtube/data/guides/authentication).
   * Specifies the YouTube channel ID of the channel to act on behalf of for this
   * broadcast request. Required whenever `onBehalfOfContentOwner` is set, and
   * usable only in conjunction with that parameter. The CMS account must be
   * linked to the content owner specified by `onBehalfOfContentOwner`, and that
   * content owner must link the channel specified by
   * `onBehalfOfContentOwnerChannel`.
   * @return LiveBroadcast
   * @throws \Google\Service\Exception
   */
  public function transition($broadcastStatus, $id, $part, $optParams = [])
  {
    $params = ['broadcastStatus' => $broadcastStatus, 'id' => $id, 'part' => $part];
    $params = array_merge($params, $optParams);
    return $this->call('transition', [$params], LiveBroadcast::class);
  }
  /**
   * Updates a broadcast. In the `LiveBroadcast` request body, specify `id` to
   * identify the broadcast. Other property behavior depends on the `part`
   * parameter: * `snippet`: Requires `snippet.scheduledStartTime`; omitted
   * `title`, `description`, `categoryId`, and `scheduledEndTime` values preserve
   * their existing values. * `status`: Omitting `status.privacyStatus` preserves
   * its existing value. You can't modify `status.selfDeclaredMadeForKids` in an
   * update. * `contentDetails`: Requires `monitorStream.enableMonitorStream` (and
   * `monitorStream.broadcastStreamDelayMs` when `enableMonitorStream` is `true`).
   * Omitting `enableClosedCaptions` and `closedCaptionsType` disables captions
   * before testing; once `testing` or `live` starts, omitting them fails if
   * captions are enabled on the broadcast and succeeds if captions are already
   * disabled. `360` broadcasts must resend `projection: "360"` after testing
   * starts. Omitted `enableEmbed`, `enableDvr`, `recordFromStart`,
   * `enableAutoStart`, `enableAutoStop`, `latencyPreference`, and
   * `availabilityConfig` values preserve their existing values. *
   * `monetizationDetails`: Available for YouTube Partner Program (YPP) channels;
   * requires `adsMonetizationStatus` (and `cuepointSchedule` with `enabled` when
   * `adsMonetizationStatus` is `on`), except for pause-only updates specifying
   * only `cuepointSchedule.pauseAdsUntil`. For method-specific error responses,
   * see [liveBroadcasts.update errors](https://developers.google.com/youtube/data
   * /reference/rest/v3/errors#liveBroadcasts_youtube.liveBroadcasts.update). For
   * code examples, see [liveBroadcasts.update code snippets](https://developers.g
   * oogle.com/youtube/data/code_samples/code_snippets?method=liveBroadcasts.updat
   * e). (liveBroadcasts.update)
   *
   * @param string|array $part Required. Identifies the properties that the write
   * operation sets as well as the properties that the API response includes.
   * Settable parts are `contentDetails`, `monetizationDetails`, `snippet`, and
   * `status`. Response parts are `contentDetails`, `id`, `monetizationDetails`,
   * `snippet`, `statistics`, and `status`. Properties omitted from a specified
   * writable part generally keep their existing values, except that omitting
   * `snippet.scheduledStartTime` fails, omitting
   * `contentDetails.monitorStream.enableMonitorStream` (or
   * `broadcastStreamDelayMs` when the monitor stream is enabled) fails, and
   * omitting closed-caption settings disables captions before testing.
   * @param LiveBroadcast $postBody
   * @param array $optParams Optional parameters.
   *
   * @opt_param string onBehalfOfContentOwner Intended exclusively for YouTube
   * content partners and valid only in an [authorized
   * request](https://developers.google.com/youtube/data/guides/authentication).
   * Indicates that the request's authorization credentials identify a YouTube CMS
   * user acting on behalf of the specified content owner, allowing partners that
   * manage multiple channels to authenticate once and access data for linked
   * channels. The CMS account must be linked to the specified YouTube content
   * owner.
   * @opt_param string onBehalfOfContentOwnerChannel Intended exclusively for
   * YouTube content partners and valid only in an [authorized
   * request](https://developers.google.com/youtube/data/guides/authentication).
   * Specifies the YouTube channel ID of the channel to act on behalf of for this
   * broadcast request. Required whenever `onBehalfOfContentOwner` is set, and
   * usable only in conjunction with that parameter. The CMS account must be
   * linked to the content owner specified by `onBehalfOfContentOwner`, and that
   * content owner must link the channel specified by
   * `onBehalfOfContentOwnerChannel`.
   * @return LiveBroadcast
   * @throws \Google\Service\Exception
   */
  public function update($part, LiveBroadcast $postBody, $optParams = [])
  {
    $params = ['part' => $part, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('update', [$params], LiveBroadcast::class);
  }
}

// Adding a class alias for backwards compatibility with the previous class name.
class_alias(LiveBroadcasts::class, 'Google_Service_YouTube_Resource_LiveBroadcasts');
