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

use Google\Service\YouTube\Comment;
use Google\Service\YouTube\CommentListResponse;

/**
 * The "comments" collection of methods.
 * Typical usage is:
 *  <code>
 *   $youtubeService = new Google\Service\YouTube(...);
 *   $comments = $youtubeService->comments;
 *  </code>
 */
class Comments extends \Google\Service\Resource
{
  /**
   * Deletes a comment. Only the comment's author can call this method to delete a
   * comment. Channel owners and moderators can hide unwanted comments by calling
   * `comments.setModerationStatus` with `moderationStatus` set to `rejected`. For
   * error details, see [comments.delete errors](https://developers.google.com/you
   * tube/data/reference/rest/v3/errors#comments_youtube.comments.delete). For
   * code examples, see [comments.delete code snippets](https://developers.google.
   * com/youtube/data/code_samples/code_snippets?method=comments.delete).
   * (comments.delete)
   *
   * @param string $id Required. The `id` parameter specifies the comment ID for
   * the resource being deleted.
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
   * Creates a reply to an existing comment. To add a top-level comment to a video
   * or a post, use `commentThreads.insert`. Comments on posts are in a pilot
   * phase with access limited to select launch partners (approved Google Cloud
   * projects). Broader public API access is planned for General Availability in
   * 2027. Provide a `comment` resource in the request body that sets
   * `snippet.parentId` (required) to the ID of the parent comment and
   * `snippet.textOriginal` (required) to the reply text. For error details, see
   * [comments.insert errors](https://developers.google.com/youtube/data/reference
   * /rest/v3/errors#comments_youtube.comments.insert). For code examples, see
   * [comments.insert code snippets](https://developers.google.com/youtube/data/co
   * de_samples/code_snippets?method=comments.insert). (comments.insert)
   *
   * @param string|array $part Required. The `part` parameter identifies the
   * properties that the API response includes. Set the parameter value to
   * `snippet`.
   * @param Comment $postBody
   * @param array $optParams Optional parameters.
   * @return Comment
   * @throws \Google\Service\Exception
   */
  public function insert($part, Comment $postBody, $optParams = [])
  {
    $params = ['part' => $part, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('insert', [$params], Comment::class);
  }
  /**
   * Returns a list of comments that match the API request parameters. This method
   * returns public comments without user authorization, plus the authenticated
   * author's own held comments when authorized. It doesn't return `heldForReview`
   * or `likelySpam` comments to channel owners or moderators; use [`commentThread
   * s.list`](https://developers.google.com/youtube/data/reference/rest/v3/comment
   * Threads/list) with `moderationStatus=heldForReview` instead. For error
   * details, see [comments.list errors](https://developers.google.com/youtube/dat
   * a/reference/rest/v3/errors#comments_youtube.comments.list). For code
   * examples, see [comments.list code snippets](https://developers.google.com/you
   * tube/data/code_samples/code_snippets?method=comments.list).
   * (comments.listComments)
   *
   * @param string|array $part Required. The `part` parameter specifies a comma-
   * separated list of `comment` resource properties that the API response
   * includes. Valid values are `id` and `snippet`.
   * @param array $optParams Optional parameters.
   *
   * @opt_param string id Returns the comments with the given IDs. Specify a
   * single comment ID or a comma-separated list of comment IDs. A request must
   * specify a value for either `id` or `parentId`, but not both. When using the
   * `id` parameter, specify at most 50 comment IDs.
   * @opt_param string maxResults The `maxResults` parameter specifies the maximum
   * number of items returned in the result set. Acceptable values are `1` to
   * `100`, inclusive. The default value is `20`. This parameter isn't supported
   * when filtering by `id`.
   * @opt_param string pageToken The `pageToken` parameter identifies a specific
   * page in the result set to return. In an API response, the `nextPageToken`
   * property identifies another page that can be retrieved. This parameter isn't
   * supported when filtering by `id`.
   * @opt_param string parentId Returns replies to the specified comment. YouTube
   * supports one level of replies (replies to top-level comments), though replies
   * to replies may be supported in the future. A request must specify a value for
   * either `parentId` or `id`, but not both.
   * @opt_param string textFormat The requested text format for the returned
   * comments. Defaults to `html`.
   * @return CommentListResponse
   * @throws \Google\Service\Exception
   */
  public function listComments($part, $optParams = [])
  {
    $params = ['part' => $part];
    $params = array_merge($params, $optParams);
    return $this->call('list', [$params], CommentListResponse::class);
  }
  /**
   * Expresses the caller's opinion that one or more comments should be flagged as
   * spam. (comments.markAsSpam)
   *
   * @param string|array $id Flags the comments with the given IDs as spam in the
   * caller's opinion.
   * @param array $optParams Optional parameters.
   * @throws \Google\Service\Exception
   */
  public function markAsSpam($id, $optParams = [])
  {
    $params = ['id' => $id];
    $params = array_merge($params, $optParams);
    return $this->call('markAsSpam', [$params]);
  }
  /**
   * Sets the moderation status of one or more comments. Channel owners and
   * comment managers can set `moderationStatus` to `heldForReview`, `published`,
   * or `rejected`, and can set `banAuthor` to `true`. Channel moderators can set
   * `moderationStatus` only to `heldForReview` or `rejected`, and when setting
   * `banAuthor` to `true`, can't ban channel owners, comment managers, or other
   * moderators. For error details, see [comments.setModerationStatus errors](http
   * s://developers.google.com/youtube/data/reference/rest/v3/errors#comments_yout
   * ube.comments.setModerationStatus). For code examples, see
   * [comments.setModerationStatus code snippets](https://developers.google.com/yo
   * utube/data/code_samples/code_snippets?method=comments.setModerationStatus).
   * (comments.setModerationStatus)
   *
   * @param string|array $id Required. The `id` parameter specifies a comma-
   * separated list of IDs that identify the comments whose moderation status is
   * being updated. Specify at most 50 comment IDs per request.
   * @param string $moderationStatus Required. Specifies the requested moderation
   * status. Valid values are `heldForReview`, `published`, and `rejected`.
   * Setting a top-level comment's moderation status to `rejected` also hides all
   * of its replies. Comments can have statuses, such as `likelySpam`, that you
   * can't set through this method. After a comment's moderation status is set to
   * `rejected`, it can't be changed to `published`.
   * @param array $optParams Optional parameters.
   *
   * @opt_param bool banAuthor Sets whether to add the comment's author to the
   * channel's banned users list. When set to `true`, all future comments from the
   * author are automatically rejected. The default value is `false`. This
   * parameter is valid only when `moderationStatus` is set to `rejected`.
   * @throws \Google\Service\Exception
   */
  public function setModerationStatus($id, $moderationStatus, $optParams = [])
  {
    $params = ['id' => $id, 'moderationStatus' => $moderationStatus];
    $params = array_merge($params, $optParams);
    return $this->call('setModerationStatus', [$params]);
  }
  /**
   * Modifies a comment. Comments on posts are in a pilot phase with access
   * limited to select launch partners (approved Google Cloud projects). Broader
   * public API access is planned for General Availability in 2027. Provide a
   * `comment` resource in the request body with `id` (required), and set
   * `snippet.textOriginal`, `snippet.viewerRating` (`like` or `dislike`), or
   * both. Setting only `snippet.viewerRating` to `none` isn't supported. Editing
   * the text of a GIF comment isn't allowed. For error details, see
   * [comments.update errors](https://developers.google.com/youtube/data/reference
   * /rest/v3/errors#comments_youtube.comments.update). For code examples, see
   * [comments.update code snippets](https://developers.google.com/youtube/data/co
   * de_samples/code_snippets?method=comments.update). (comments.update)
   *
   * @param string|array $part Required. The `part` parameter identifies the
   * properties that the API response includes. You must include at least
   * `snippet` in the parameter value, because that part contains all of the
   * properties that the API request can update. Valid values are `id` and
   * `snippet`.
   * @param Comment $postBody
   * @param array $optParams Optional parameters.
   * @return Comment
   * @throws \Google\Service\Exception
   */
  public function update($part, Comment $postBody, $optParams = [])
  {
    $params = ['part' => $part, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('update', [$params], Comment::class);
  }
}

// Adding a class alias for backwards compatibility with the previous class name.
class_alias(Comments::class, 'Google_Service_YouTube_Resource_Comments');
