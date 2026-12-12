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

namespace Google\Service\HangoutsChat;

class StreamMessage extends \Google\Collection
{
  /**
   * Represents the unspecified value.
   */
  public const MARKUP_SYNTAX_MARKUP_SYNTAX_UNSPECIFIED = 'MARKUP_SYNTAX_UNSPECIFIED';
  /**
   * Uses Google Chat's markup syntax. See
   * https://developers.google.com/workspace/chat/format-messages#format-texts
   * for more information.
   */
  public const MARKUP_SYNTAX_MARKUP_SYNTAX_CHAT = 'MARKUP_SYNTAX_CHAT';
  /**
   * Uses Markdown syntax. This syntax is based on the
   * [CommonMark](https://commonmark.org/help/) specification, with additional
   * extensions. See https://developers.google.com/workspace/chat/format-
   * messages#format-texts for more information.
   */
  public const MARKUP_SYNTAX_MARKUP_SYNTAX_MARKDOWN = 'MARKUP_SYNTAX_MARKDOWN';
  protected $collection_key = 'streamContentChunks';
  /**
   * Optional. Specifies how the server interprets the stream content chunks.
   *
   * @var string
   */
  public $markupSyntax;
  /**
   * Identifier. Resource name of the stream message. Format:
   * `spaces/{space}/streamMessages/{stream_message}`
   *
   * @var string
   */
  public $name;
  /**
   * Optional. Token returned by the server for sequencing subsequent stream
   * requests. Pass this token as `chunk_token` when appending or committing
   * content, or populate `next_chunk_token` when updating the stream message.
   *
   * @var string
   */
  public $nextChunkToken;
  /**
   * Required. Plain-text progress status displayed for the active stream
   * message. Maximum length is 250 characters. Must be non-empty when creating
   * a stream message or when included in `update_mask` during an update.
   *
   * @var string
   */
  public $progressText;
  /**
   * Resource name of the message that the stream message is referencing, such
   * as the user message that invoked the Chat app. Must belong to the same
   * space and be accessible to the Chat app. The space must have threading
   * enabled. Format: `spaces/{space}/messages/{message}`
   *
   * @var string
   */
  public $referencedMessage;
  protected $streamContentChunksType = StreamContentChunk::class;
  protected $streamContentChunksDataType = 'array';

  /**
   * Optional. Specifies how the server interprets the stream content chunks.
   *
   * Accepted values: MARKUP_SYNTAX_UNSPECIFIED, MARKUP_SYNTAX_CHAT,
   * MARKUP_SYNTAX_MARKDOWN
   *
   * @param self::MARKUP_SYNTAX_* $markupSyntax
   */
  public function setMarkupSyntax($markupSyntax)
  {
    $this->markupSyntax = $markupSyntax;
  }
  /**
   * @return self::MARKUP_SYNTAX_*
   */
  public function getMarkupSyntax()
  {
    return $this->markupSyntax;
  }
  /**
   * Identifier. Resource name of the stream message. Format:
   * `spaces/{space}/streamMessages/{stream_message}`
   *
   * @param string $name
   */
  public function setName($name)
  {
    $this->name = $name;
  }
  /**
   * @return string
   */
  public function getName()
  {
    return $this->name;
  }
  /**
   * Optional. Token returned by the server for sequencing subsequent stream
   * requests. Pass this token as `chunk_token` when appending or committing
   * content, or populate `next_chunk_token` when updating the stream message.
   *
   * @param string $nextChunkToken
   */
  public function setNextChunkToken($nextChunkToken)
  {
    $this->nextChunkToken = $nextChunkToken;
  }
  /**
   * @return string
   */
  public function getNextChunkToken()
  {
    return $this->nextChunkToken;
  }
  /**
   * Required. Plain-text progress status displayed for the active stream
   * message. Maximum length is 250 characters. Must be non-empty when creating
   * a stream message or when included in `update_mask` during an update.
   *
   * @param string $progressText
   */
  public function setProgressText($progressText)
  {
    $this->progressText = $progressText;
  }
  /**
   * @return string
   */
  public function getProgressText()
  {
    return $this->progressText;
  }
  /**
   * Resource name of the message that the stream message is referencing, such
   * as the user message that invoked the Chat app. Must belong to the same
   * space and be accessible to the Chat app. The space must have threading
   * enabled. Format: `spaces/{space}/messages/{message}`
   *
   * @param string $referencedMessage
   */
  public function setReferencedMessage($referencedMessage)
  {
    $this->referencedMessage = $referencedMessage;
  }
  /**
   * @return string
   */
  public function getReferencedMessage()
  {
    return $this->referencedMessage;
  }
  /**
   * Optional. Input only. A list of chunks that define the content of the
   * stream message.
   *
   * @param StreamContentChunk[] $streamContentChunks
   */
  public function setStreamContentChunks($streamContentChunks)
  {
    $this->streamContentChunks = $streamContentChunks;
  }
  /**
   * @return StreamContentChunk[]
   */
  public function getStreamContentChunks()
  {
    return $this->streamContentChunks;
  }
}

// Adding a class alias for backwards compatibility with the previous class name.
class_alias(StreamMessage::class, 'Google_Service_HangoutsChat_StreamMessage');
