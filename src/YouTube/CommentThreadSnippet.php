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

class CommentThreadSnippet extends \Google\Model
{
  /**
   * Indicates whether the viewer can reply to the thread. This value is viewer-
   * specific; other viewers might see a different value.
   *
   * @var bool
   */
  public $canReply;
  /**
   * The YouTube channel associated with the comments in the thread. The
   * `snippet.videoId` or `snippet.postId` property identifies the video or
   * post.
   *
   * @var string
   */
  public $channelId;
  /**
   * Indicates whether the thread, including all of its comments and replies, is
   * visible to all YouTube users. Always `true`.
   *
   * @var bool
   */
  public $isPublic;
  protected $topLevelCommentType = Comment::class;
  protected $topLevelCommentDataType = '';
  /**
   * The total number of replies submitted in response to the top-level comment
   * (excluding the top-level comment itself).
   *
   * @var string
   */
  public $totalReplyCount;
  /**
   * The ID of the video the comments refer to, if any.
   *
   * @var string
   */
  public $videoId;

  /**
   * Indicates whether the viewer can reply to the thread. This value is viewer-
   * specific; other viewers might see a different value.
   *
   * @param bool $canReply
   */
  public function setCanReply($canReply)
  {
    $this->canReply = $canReply;
  }
  /**
   * @return bool
   */
  public function getCanReply()
  {
    return $this->canReply;
  }
  /**
   * The YouTube channel associated with the comments in the thread. The
   * `snippet.videoId` or `snippet.postId` property identifies the video or
   * post.
   *
   * @param string $channelId
   */
  public function setChannelId($channelId)
  {
    $this->channelId = $channelId;
  }
  /**
   * @return string
   */
  public function getChannelId()
  {
    return $this->channelId;
  }
  /**
   * Indicates whether the thread, including all of its comments and replies, is
   * visible to all YouTube users. Always `true`.
   *
   * @param bool $isPublic
   */
  public function setIsPublic($isPublic)
  {
    $this->isPublic = $isPublic;
  }
  /**
   * @return bool
   */
  public function getIsPublic()
  {
    return $this->isPublic;
  }
  /**
   * The thread's top-level comment.
   *
   * @param Comment $topLevelComment
   */
  public function setTopLevelComment(Comment $topLevelComment)
  {
    $this->topLevelComment = $topLevelComment;
  }
  /**
   * @return Comment
   */
  public function getTopLevelComment()
  {
    return $this->topLevelComment;
  }
  /**
   * The total number of replies submitted in response to the top-level comment
   * (excluding the top-level comment itself).
   *
   * @param string $totalReplyCount
   */
  public function setTotalReplyCount($totalReplyCount)
  {
    $this->totalReplyCount = $totalReplyCount;
  }
  /**
   * @return string
   */
  public function getTotalReplyCount()
  {
    return $this->totalReplyCount;
  }
  /**
   * The ID of the video the comments refer to, if any.
   *
   * @param string $videoId
   */
  public function setVideoId($videoId)
  {
    $this->videoId = $videoId;
  }
  /**
   * @return string
   */
  public function getVideoId()
  {
    return $this->videoId;
  }
}

// Adding a class alias for backwards compatibility with the previous class name.
class_alias(CommentThreadSnippet::class, 'Google_Service_YouTube_CommentThreadSnippet');
