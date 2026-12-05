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

use Google\Service\YouTube\Subscription;
use Google\Service\YouTube\SubscriptionListResponse;

/**
 * The "subscriptions" collection of methods.
 * Typical usage is:
 *  <code>
 *   $youtubeService = new Google\Service\YouTube(...);
 *   $subscriptions = $youtubeService->subscriptions;
 *  </code>
 */
class Subscriptions extends \Google\Service\Resource
{
  /**
   * Deletes a subscription. If successful, this method returns an HTTP `204 No
   * Content` response with an empty body. For method-specific error responses,
   * see [subscriptions.delete errors](https://developers.google.com/youtube/data/
   * reference/rest/v3/errors#subscriptions_youtube.subscriptions.delete). For
   * code examples, see [subscriptions.delete code snippets](https://developers.go
   * ogle.com/youtube/data/code_samples/code_snippets?method=subscriptions.delete)
   * . (subscriptions.delete)
   *
   * @param string $id Required. Identifies the YouTube subscription to delete,
   * using the `id` property from a `subscription` resource. The authenticated
   * user must own the subscription.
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
   * Adds a subscription for the authenticated user's channel. In the
   * `Subscription` request body, `snippet.resourceId.channelId` is required to
   * identify the channel to subscribe to (omitting it or passing an invalid
   * channel ID returns `404 publisherNotFound`), and `part` must include
   * `snippet`. If specified, `snippet.channelId` must match the authenticated
   * user's channel ID. The authenticated user must have a verified email address.
   * YouTube doesn't persist `contentDetails.activityType`; new subscriptions
   * always include all public activity. For method-specific error responses, see
   * [subscriptions.insert errors](https://developers.google.com/youtube/data/refe
   * rence/rest/v3/errors#subscriptions_youtube.subscriptions.insert). For code
   * examples, see [subscriptions.insert code snippets](https://developers.google.
   * com/youtube/data/code_samples/code_snippets?method=subscriptions.insert).
   * (subscriptions.insert)
   *
   * @param string|array $part Required. The `part` parameter serves two purposes
   * in this operation. It identifies the properties that the write operation sets
   * as well as the properties that the API response includes. Valid values are
   * `contentDetails`, `id`, `snippet`, and `subscriberSnippet`. Set `part` to
   * include `snippet`, because the request body must contain the `snippet`
   * object.
   * @param Subscription $postBody
   * @param array $optParams Optional parameters.
   * @return Subscription
   * @throws \Google\Service\Exception
   */
  public function insert($part, Subscription $postBody, $optParams = [])
  {
    $params = ['part' => $part, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('insert', [$params], Subscription::class);
  }
  /**
   * Returns subscription resources that match the API request criteria. Requests
   * that use `channelId` to retrieve public subscriptions don't require OAuth 2.0
   * authorization. Requests that use `id`, `mine`, `mySubscribers`, or
   * `myRecentSubscribers` require OAuth 2.0 authorization. For method-specific
   * error responses, see [subscriptions.list errors](https://developers.google.co
   * m/youtube/data/reference/rest/v3/errors#subscriptions_youtube.subscriptions.l
   * ist). For code examples, see [subscriptions.list code snippets](https://devel
   * opers.google.com/youtube/data/code_samples/code_snippets?method=subscriptions
   * .list). (subscriptions.listSubscriptions)
   *
   * @param string|array $part Required. Specifies a comma-separated list of one
   * or more `subscription` resource properties that the API response includes. If
   * the parameter identifies a property that contains child properties, the child
   * properties are included in the response. For example, in a `subscription`
   * resource, the `snippet` property contains other properties, such as a display
   * title for the subscription. Setting `part=snippet` returns all of those
   * nested properties. Valid values are `contentDetails`, `id`, `snippet`, and
   * `subscriberSnippet`.
   * @param array $optParams Optional parameters.
   *
   * @opt_param string channelId Specifies a YouTube channel ID to return that
   * channel's public subscriptions (or the authenticated user's subscriptions
   * when matching the caller's channel). Requests for public subscriptions don't
   * require OAuth 2.0 authorization. Specify exactly one filter parameter
   * (`channelId`, `id`, `mine`, `myRecentSubscribers`, or `mySubscribers`).
   * @opt_param string forChannelId Specifies a comma-separated list of channel
   * IDs. The API response includes only subscriptions matching those channels.
   * @opt_param string id Specifies a comma-separated list of up to 50 YouTube
   * subscription IDs to retrieve. Specify exactly one filter parameter
   * (`channelId`, `id`, `mine`, `myRecentSubscribers`, or `mySubscribers`).
   * Requires OAuth 2.0 authorization and returns only subscriptions belonging to
   * the authenticated user (IDs belonging to other users are skipped).
   * @opt_param string maxResults Specifies the maximum number of items returned
   * in the result set. Acceptable values are `0` to `50`, inclusive. The default
   * value is `5`.
   * @opt_param bool mine Set to `true` to retrieve a feed of the authenticated
   * user's subscriptions (setting `false` fails with HTTP 400). Requires OAuth
   * 2.0 authorization. Specify exactly one filter parameter (`channelId`, `id`,
   * `mine`, `myRecentSubscribers`, or `mySubscribers`).
   * @opt_param bool myRecentSubscribers Set to `true` to retrieve subscribers of
   * the authenticated user who have made their subscriptions public, sorted in
   * reverse chronological order (newest first), up to 1,000 results. Only `true`
   * is supported. Requires OAuth 2.0 authorization. Specify exactly one filter
   * parameter (`channelId`, `id`, `mine`, `myRecentSubscribers`, or
   * `mySubscribers`).
   * @opt_param bool mySubscribers Set to `true` to retrieve subscribers of the
   * authenticated user who have made their subscriptions public, sorted in
   * reverse chronological order (newest first), up to 1,000 results. Only `true`
   * is supported. Requires OAuth 2.0 authorization. Specify exactly one filter
   * parameter (`channelId`, `id`, `mine`, `myRecentSubscribers`, or
   * `mySubscribers`).
   * @opt_param string onBehalfOfContentOwner Intended exclusively for YouTube
   * content partners. Indicates that the request's authorization credentials
   * identify a YouTube CMS user acting on behalf of the content owner specified
   * in the parameter value. The CMS account that the user authenticates with must
   * be linked to the specified YouTube content owner. Although the API validates
   * content owner authorization (and requires `onBehalfOfContentOwnerChannel`
   * when combined with `mine=true`), `subscriptions.list` doesn't support channel
   * delegation and evaluates user-scoped filters (`mine`, `id`, `mySubscribers`,
   * and `myRecentSubscribers`) against the authenticated user's account.
   * @opt_param string onBehalfOfContentOwnerChannel Intended exclusively for
   * YouTube content partners and valid only in a properly [authorized
   * request](https://developers.google.com/youtube/data/guides/authentication).
   * Specifies a YouTube channel ID and can only be used together with
   * `onBehalfOfContentOwner`, which is required when specifying this parameter.
   * The authenticating CMS account must be linked to the specified content owner
   * and have reader permissions on the specified channel. Although the API
   * validates these permissions, `subscriptions.list` doesn't delegate
   * subscription queries to the specified channel and evaluates user-scoped
   * filters (`mine`, `id`, `mySubscribers`, and `myRecentSubscribers`) against
   * the authenticated user's account.
   * @opt_param string order Specifies how to sort returned subscriptions when
   * listing the authenticated user's own subscriptions (`mine=true`, or
   * `channelId` matching the caller); ignored for other filters. The default
   * value is `relevance`. Valid values are `alphabetical` (sort alphabetically),
   * `relevance` (sort by relevance), and `unread` (sort by order of activity).
   * @opt_param string pageToken Identifies a specific page in the result set to
   * return (up to 1,000 reachable results). In an API response, the
   * `nextPageToken` and `prevPageToken` properties identify other pages that can
   * be retrieved.
   * @return SubscriptionListResponse
   * @throws \Google\Service\Exception
   */
  public function listSubscriptions($part, $optParams = [])
  {
    $params = ['part' => $part];
    $params = array_merge($params, $optParams);
    return $this->call('list', [$params], SubscriptionListResponse::class);
  }
}

// Adding a class alias for backwards compatibility with the previous class name.
class_alias(Subscriptions::class, 'Google_Service_YouTube_Resource_Subscriptions');
