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

use Google\Service\YouTube\ActivityListResponse;

/**
 * The "activities" collection of methods.
 * Typical usage is:
 *  <code>
 *   $youtubeService = new Google\Service\YouTube(...);
 *   $activities = $youtubeService->activities;
 *  </code>
 */
class Activities extends \Google\Service\Resource
{
  /**
   * Returns a list of channel activity events that match the request criteria.
   * For example, you can retrieve events associated with a particular channel or
   * with the authenticated user's channel. Requests that use the `channelId`
   * filter don't require OAuth 2.0 authorization. Requests that use `mine=true`
   * or `home=true` require authorization. For method-specific error responses,
   * see [activities.list errors](https://developers.google.com/youtube/data/refer
   * ence/rest/v3/errors#activities_youtube.activities.list). For code examples,
   * see [activities.list code snippets](https://developers.google.com/youtube/dat
   * a/code_samples/code_snippets?method=activities.list).
   * (activities.listActivities)
   *
   * @param string|array $part Required. Specifies a comma-separated list of one
   * or more `activity` resource properties that the API response includes. If the
   * parameter identifies a property that contains child properties, the child
   * properties are included in the response. For example, in an `activity`
   * resource, the `snippet` property contains properties that identify the
   * activity type, display title, and description. Setting `part=snippet` returns
   * all of those nested properties. Valid values are `contentDetails`, `id`, and
   * `snippet`.
   * @param array $optParams Optional parameters.
   *
   * @opt_param string channelId Specifies a unique YouTube channel ID to retrieve
   * that channel's activities. Specify exactly one filter parameter (`channelId`
   * or `mine`). Requests that specify `channelId` don't require OAuth 2.0
   * authorization.
   * @opt_param bool home Deprecated: Home activity feeds are no longer supported;
   * use `channelId` or `mine` to retrieve a channel's activities instead.
   * Requires OAuth 2.0 authorization and returns an empty response when set to
   * `true`.
   * @opt_param string maxResults Specifies the maximum number of items returned
   * in the result set. Acceptable values are `0` to `50`, inclusive. The default
   * value is `5`.
   * @opt_param bool mine Set this parameter's value to `true` to retrieve a feed
   * of the authenticated user's activities. Requires OAuth 2.0 authorization.
   * Specify exactly one filter parameter (`channelId` or `mine`).
   * @opt_param string pageToken The `pageToken` parameter identifies a specific
   * page in the result set that should be returned. In an API response, the
   * `nextPageToken` and `prevPageToken` properties identify other pages that
   * could be retrieved.
   * @opt_param string publishedAfter Specifies the earliest date and time that an
   * activity must occur to be included in the response.
   * @opt_param string publishedBefore Specifies the latest date and time before
   * which an activity must occur to be included in the response.
   * @opt_param string regionCode
   * @return ActivityListResponse
   * @throws \Google\Service\Exception
   */
  public function listActivities($part, $optParams = [])
  {
    $params = ['part' => $part];
    $params = array_merge($params, $optParams);
    return $this->call('list', [$params], ActivityListResponse::class);
  }
}

// Adding a class alias for backwards compatibility with the previous class name.
class_alias(Activities::class, 'Google_Service_YouTube_Resource_Activities');
