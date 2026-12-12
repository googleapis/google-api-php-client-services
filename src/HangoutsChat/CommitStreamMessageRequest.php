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

class CommitStreamMessageRequest extends \Google\Collection
{
  protected $collection_key = 'streamContentChunks';
  /**
   * Required. Token for committing the stream message, obtained from the
   * `next_chunk_token` field of the previous stream response.
   *
   * @var string
   */
  public $chunkToken;
  protected $streamContentChunksType = StreamContentChunk::class;
  protected $streamContentChunksDataType = 'array';

  /**
   * Required. Token for committing the stream message, obtained from the
   * `next_chunk_token` field of the previous stream response.
   *
   * @param string $chunkToken
   */
  public function setChunkToken($chunkToken)
  {
    $this->chunkToken = $chunkToken;
  }
  /**
   * @return string
   */
  public function getChunkToken()
  {
    return $this->chunkToken;
  }
  /**
   * Optional. Any final chunks to append before finalizing the message.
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
class_alias(CommitStreamMessageRequest::class, 'Google_Service_HangoutsChat_CommitStreamMessageRequest');
