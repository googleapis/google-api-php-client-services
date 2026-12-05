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

class CommentSnippet extends \Google\Model
{
  /**
   * The comment is available for public display.
   */
  public const MODERATION_STATUS_published = 'published';
  /**
   * The comment is awaiting review by a moderator.
   */
  public const MODERATION_STATUS_heldForReview = 'heldForReview';
  /**
   * The comment is classified as likely spam. This value can't be set using
   * `comments.setModerationStatus`.
   */
  public const MODERATION_STATUS_likelySpam = 'likelySpam';
  /**
   * The comment is unfit for display.
   */
  public const MODERATION_STATUS_rejected = 'rejected';
  /**
   * The entity has not been rated.
   */
  public const VIEWER_RATING_none = 'none';
  /**
   * The entity is liked.
   */
  public const VIEWER_RATING_like = 'like';
  /**
   * The entity is disliked.
   */
  public const VIEWER_RATING_dislike = 'dislike';
  protected $authorChannelIdType = CommentSnippetAuthorChannelId::class;
  protected $authorChannelIdDataType = '';
  /**
   * The URL of the comment author's YouTube channel, if available.
   *
   * @var string
   */
  public $authorChannelUrl;
  /**
   * The display name of the user who posted the comment.
   *
   * @var string
   */
  public $authorDisplayName;
  /**
   * The URL for the avatar of the user who posted the comment.
   *
   * @var string
   */
  public $authorProfileImageUrl;
  /**
   * Indicates whether the viewer can rate the comment.
   *
   * @var bool
   */
  public $canRate;
  /**
   * The ID of the YouTube channel associated with the comment (the channel that
   * owns the video or post the comment refers to).
   *
   * @var string
   */
  public $channelId;
  /**
   * Output only. The URL of the image or animated GIF attached to the comment,
   * if any. This property is only present when a comment contains an image or
   * GIF. The URL is served as a signed link with a six-hour time to live (TTL)
   * and expires six hours after retrieval.
   *
   * @var string
   */
  public $imageUrl;
  /**
   * The total number of likes (positive ratings) the comment has received.
   *
   * @var string
   */
  public $likeCount;
  /**
   * The comment's moderation status. This property is populated whenever a
   * returned comment is held for review (`heldForReview`) or flagged as spam
   * (`likelySpam`), and is omitted for published comments.
   *
   * @var string
   */
  public $moderationStatus;
  /**
   * The unique ID of the parent top-level comment. This property is only set if
   * the comment was submitted as a reply to another comment.
   *
   * @var string
   */
  public $parentId;
  /**
   * The date and time when the comment was originally published.
   *
   * @var string
   */
  public $publishedAt;
  /**
   * The comment's text, formatted as either HTML or plain text depending on the
   * `textFormat` parameter in `comments.list` and `commentThreads.list`
   * requests (or plain text in `comments.insert` and `comments.update`
   * responses).
   *
   * @var string
   */
  public $textDisplay;
  /**
   * The original, raw text of the comment as initially posted or last updated.
   *
   * @var string
   */
  public $textOriginal;
  /**
   * The date and time when the comment was last updated.
   *
   * @var string
   */
  public $updatedAt;
  /**
   * The ID of the video the comment refers to, if any. The API returns this
   * field only for comments in a `commentThread` resource, in
   * `snippet.topLevelComment` and `replies.comments[]`.
   *
   * @var string
   */
  public $videoId;
  /**
   * The rating the viewer has given to this comment.
   *
   * @var string
   */
  public $viewerRating;

  /**
   * Encapsulates information about the comment author's YouTube channel, if
   * available.
   *
   * @param CommentSnippetAuthorChannelId $authorChannelId
   */
  public function setAuthorChannelId(CommentSnippetAuthorChannelId $authorChannelId)
  {
    $this->authorChannelId = $authorChannelId;
  }
  /**
   * @return CommentSnippetAuthorChannelId
   */
  public function getAuthorChannelId()
  {
    return $this->authorChannelId;
  }
  /**
   * The URL of the comment author's YouTube channel, if available.
   *
   * @param string $authorChannelUrl
   */
  public function setAuthorChannelUrl($authorChannelUrl)
  {
    $this->authorChannelUrl = $authorChannelUrl;
  }
  /**
   * @return string
   */
  public function getAuthorChannelUrl()
  {
    return $this->authorChannelUrl;
  }
  /**
   * The display name of the user who posted the comment.
   *
   * @param string $authorDisplayName
   */
  public function setAuthorDisplayName($authorDisplayName)
  {
    $this->authorDisplayName = $authorDisplayName;
  }
  /**
   * @return string
   */
  public function getAuthorDisplayName()
  {
    return $this->authorDisplayName;
  }
  /**
   * The URL for the avatar of the user who posted the comment.
   *
   * @param string $authorProfileImageUrl
   */
  public function setAuthorProfileImageUrl($authorProfileImageUrl)
  {
    $this->authorProfileImageUrl = $authorProfileImageUrl;
  }
  /**
   * @return string
   */
  public function getAuthorProfileImageUrl()
  {
    return $this->authorProfileImageUrl;
  }
  /**
   * Indicates whether the viewer can rate the comment.
   *
   * @param bool $canRate
   */
  public function setCanRate($canRate)
  {
    $this->canRate = $canRate;
  }
  /**
   * @return bool
   */
  public function getCanRate()
  {
    return $this->canRate;
  }
  /**
   * The ID of the YouTube channel associated with the comment (the channel that
   * owns the video or post the comment refers to).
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
   * Output only. The URL of the image or animated GIF attached to the comment,
   * if any. This property is only present when a comment contains an image or
   * GIF. The URL is served as a signed link with a six-hour time to live (TTL)
   * and expires six hours after retrieval.
   *
   * @param string $imageUrl
   */
  public function setImageUrl($imageUrl)
  {
    $this->imageUrl = $imageUrl;
  }
  /**
   * @return string
   */
  public function getImageUrl()
  {
    return $this->imageUrl;
  }
  /**
   * The total number of likes (positive ratings) the comment has received.
   *
   * @param string $likeCount
   */
  public function setLikeCount($likeCount)
  {
    $this->likeCount = $likeCount;
  }
  /**
   * @return string
   */
  public function getLikeCount()
  {
    return $this->likeCount;
  }
  /**
   * The comment's moderation status. This property is populated whenever a
   * returned comment is held for review (`heldForReview`) or flagged as spam
   * (`likelySpam`), and is omitted for published comments.
   *
   * Accepted values: published, heldForReview, likelySpam, rejected
   *
   * @param self::MODERATION_STATUS_* $moderationStatus
   */
  public function setModerationStatus($moderationStatus)
  {
    $this->moderationStatus = $moderationStatus;
  }
  /**
   * @return self::MODERATION_STATUS_*
   */
  public function getModerationStatus()
  {
    return $this->moderationStatus;
  }
  /**
   * The unique ID of the parent top-level comment. This property is only set if
   * the comment was submitted as a reply to another comment.
   *
   * @param string $parentId
   */
  public function setParentId($parentId)
  {
    $this->parentId = $parentId;
  }
  /**
   * @return string
   */
  public function getParentId()
  {
    return $this->parentId;
  }
  /**
   * The date and time when the comment was originally published.
   *
   * @param string $publishedAt
   */
  public function setPublishedAt($publishedAt)
  {
    $this->publishedAt = $publishedAt;
  }
  /**
   * @return string
   */
  public function getPublishedAt()
  {
    return $this->publishedAt;
  }
  /**
   * The comment's text, formatted as either HTML or plain text depending on the
   * `textFormat` parameter in `comments.list` and `commentThreads.list`
   * requests (or plain text in `comments.insert` and `comments.update`
   * responses).
   *
   * @param string $textDisplay
   */
  public function setTextDisplay($textDisplay)
  {
    $this->textDisplay = $textDisplay;
  }
  /**
   * @return string
   */
  public function getTextDisplay()
  {
    return $this->textDisplay;
  }
  /**
   * The original, raw text of the comment as initially posted or last updated.
   *
   * @param string $textOriginal
   */
  public function setTextOriginal($textOriginal)
  {
    $this->textOriginal = $textOriginal;
  }
  /**
   * @return string
   */
  public function getTextOriginal()
  {
    return $this->textOriginal;
  }
  /**
   * The date and time when the comment was last updated.
   *
   * @param string $updatedAt
   */
  public function setUpdatedAt($updatedAt)
  {
    $this->updatedAt = $updatedAt;
  }
  /**
   * @return string
   */
  public function getUpdatedAt()
  {
    return $this->updatedAt;
  }
  /**
   * The ID of the video the comment refers to, if any. The API returns this
   * field only for comments in a `commentThread` resource, in
   * `snippet.topLevelComment` and `replies.comments[]`.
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
  /**
   * The rating the viewer has given to this comment.
   *
   * Accepted values: none, like, dislike
   *
   * @param self::VIEWER_RATING_* $viewerRating
   */
  public function setViewerRating($viewerRating)
  {
    $this->viewerRating = $viewerRating;
  }
  /**
   * @return self::VIEWER_RATING_*
   */
  public function getViewerRating()
  {
    return $this->viewerRating;
  }
}

// Adding a class alias for backwards compatibility with the previous class name.
class_alias(CommentSnippet::class, 'Google_Service_YouTube_CommentSnippet');
