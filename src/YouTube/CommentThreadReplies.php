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

namespace Google\Service\YouTube;

class CommentThreadReplies extends \Google\Collection
{
  protected $collection_key = 'comments';
  protected $commentsType = Comment::class;
  protected $commentsDataType = 'array';

  /**
   * A list of one or more replies to the top-level comment. The list contains a
   * limited number of replies (at most 5). Unless the number of returned items
   * equals `snippet.totalReplyCount`, the list is only a subset of the total
   * replies. To retrieve all replies for the top-level comment, call [`comments
   * .list`](https://developers.google.com/youtube/data/reference/rest/v3/commen
   * ts/list) and set the `parentId` parameter to the top-level comment's ID.
   *
   * @param Comment[] $comments
   */
  public function setComments($comments)
  {
    $this->comments = $comments;
  }
  /**
   * @return Comment[]
   */
  public function getComments()
  {
    return $this->comments;
  }
}

// Adding a class alias for backwards compatibility with the previous class name.
class_alias(CommentThreadReplies::class, 'Google_Service_YouTube_CommentThreadReplies');
