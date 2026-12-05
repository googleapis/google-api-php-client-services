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

use Google\Service\YouTube\CommentThread;
use Google\Service\YouTube\CommentThreadListResponse;

/**
 * The "commentThreads" collection of methods.
 * Typical usage is:
 *  <code>
 *   $youtubeService = new Google\Service\YouTube(...);
 *   $commentThreads = $youtubeService->commentThreads;
 *  </code>
 */
class CommentThreads extends \Google\Service\Resource
{
  /**
   * Creates a new top-level comment. To add a reply to an existing comment, use
   * the [`comments.insert`](https://developers.google.com/youtube/data/reference/
   * rest/v3/comments/insert) method instead. To add a comment to a post, set the
   * `snippet.postId` property. Comments on posts are in a pilot phase with access
   * limited to select launch partners (approved Google Cloud projects). Broader
   * public API access is planned for General Availability in 2027. In the request
   * body, specify `snippet.topLevelComment.snippet.textOriginal` (1 to 10,000
   * characters after trimming whitespace) and either `snippet.videoId` (for a
   * video comment) or `snippet.postId` (for a post comment, approved projects
   * only). For method-specific error responses, see [commentThreads.insert errors
   * ](https://developers.google.com/youtube/data/reference/rest/v3/errors#comment
   * Threads_youtube.commentThreads.insert). For code examples, see
   * [commentThreads.insert code snippets](https://developers.google.com/youtube/d
   * ata/code_samples/code_snippets?method=commentThreads.insert).
   * (commentThreads.insert)
   *
   * @param string|array $part Required. Identifies the `commentThread` resource
   * properties that the API response includes. Valid values are `id`, `replies`,
   * and `snippet`. The value must include `snippet` (for example,
   * `part=snippet`).
   * @param CommentThread $postBody
   * @param array $optParams Optional parameters.
   * @return CommentThread
   * @throws \Google\Service\Exception
   */
  public function insert($part, CommentThread $postBody, $optParams = [])
  {
    $params = ['part' => $part, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('insert', [$params], CommentThread::class);
  }
  /**
   * Returns a list of comment threads that match the API request parameters.
   * Retrieving comment threads for a post is in a pilot phase with access limited
   * to select launch partners (approved Google Cloud projects). Broader public
   * API access is planned for General Availability in 2027. Requests for public
   * comment threads (`moderationStatus=published` on public videos, posts, or
   * channels) can use an API key without OAuth 2.0 authorization; the listed
   * OAuth scope applies only to authorized requests. Requests that set
   * `moderationStatus=heldForReview`, retrieve comments on members-only videos,
   * or include unlisted video comments in `allThreadsRelatedToChannelId` require
   * OAuth 2.0 authorization. For method-specific error responses, see
   * [commentThreads.list errors](https://developers.google.com/youtube/data/refer
   * ence/rest/v3/errors#commentThreads_youtube.commentThreads.list). For code
   * examples, see [commentThreads.list code snippets](https://developers.google.c
   * om/youtube/data/code_samples/code_snippets?method=commentThreads.list).
   * (commentThreads.listCommentThreads)
   *
   * @param string|array $part Required. Specifies a comma-separated list of one
   * or more `commentThread` resource properties that the API response includes.
   * Valid values are `id`, `replies`, and `snippet`.
   * @param array $optParams Optional parameters.
   *
   * @opt_param string allThreadsRelatedToChannelId Returns comment threads for
   * all videos associated with the specified channel ID. Comment threads for
   * posts are omitted even for approved projects, and comments on unlisted videos
   * are included only when the authorized caller is the channel owner or a user
   * with permission to manage comments for the channel. Specify exactly one
   * filter parameter (`allThreadsRelatedToChannelId`, `id`, `postId`, or
   * `videoId`). This parameter isn't supported with `order=relevance`.
   * @opt_param string channelId Returns the comment threads for all the channel
   * comments (ie does not include comments left on videos).
   * @opt_param string id Specifies a comma-separated list of comment thread IDs
   * to retrieve. Specify exactly one filter parameter
   * (`allThreadsRelatedToChannelId`, `id`, `postId`, or `videoId`). Up to 50 IDs
   * can be requested per call.
   * @opt_param string maxResults Specifies the maximum number of items returned
   * in the result set. Acceptable values are `1` to `100`, inclusive. The default
   * value is `20`. This parameter isn't supported with the `id` parameter.
   * @opt_param string moderationStatus Limits the returned comment threads to
   * those with the specified moderation status. The default value is `published`.
   * The API ignores this parameter when the request specifies `id` or
   * `order=relevance` (except for deprecated `likelySpam`, which returns an empty
   * list); with `order=relevance`, the response contains published comment
   * threads. Setting `moderationStatus=heldForReview` requires an [authorized
   * request](https://developers.google.com/youtube/data/guides/authentication)
   * from the channel owner or a user with permission to manage comments for the
   * channel. Valid values for this method: * `published` (default): Retrieve
   * threads of published comments. * `heldForReview`: Retrieve comment threads
   * awaiting review, including comments classified as likely spam. A thread is
   * included if its top-level comment or at least one reply is awaiting review. *
   * `likelySpam`: Deprecated. Always returns an empty list; comments classified
   * as likely spam are returned under `heldForReview`. The `rejected` enum value
   * isn't supported for this method and falls back to `published`.
   * @opt_param string order Specifies the order in which the API response lists
   * comment threads. The default value is `time`. The `relevance` value isn't
   * supported with `allThreadsRelatedToChannelId` or `searchTerms`, and this
   * parameter isn't supported with `id`.
   * @opt_param string pageToken Identifies a specific page in the result set to
   * return. In an API response, the `nextPageToken` property identifies the next
   * page that can be retrieved. This parameter isn't supported with the `id`
   * parameter.
   * @opt_param string searchTerms Limits the API response to comment threads
   * containing the specified search terms. This parameter isn't supported with
   * `id` or `order=relevance`.
   * @opt_param string textFormat Specifies whether the API returns comments
   * formatted as HTML or plain text. The default value is `html`.
   * @opt_param string videoId Returns comment threads associated with the
   * specified video ID. Specify exactly one filter parameter
   * (`allThreadsRelatedToChannelId`, `id`, `postId`, or `videoId`).
   * @return CommentThreadListResponse
   * @throws \Google\Service\Exception
   */
  public function listCommentThreads($part, $optParams = [])
  {
    $params = ['part' => $part];
    $params = array_merge($params, $optParams);
    return $this->call('list', [$params], CommentThreadListResponse::class);
  }
}

// Adding a class alias for backwards compatibility with the previous class name.
class_alias(CommentThreads::class, 'Google_Service_YouTube_Resource_CommentThreads');
