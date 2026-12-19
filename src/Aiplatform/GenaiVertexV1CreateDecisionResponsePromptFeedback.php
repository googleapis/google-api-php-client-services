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

namespace Google\Service\Aiplatform;

class GenaiVertexV1CreateDecisionResponsePromptFeedback extends \Google\Model
{
  /**
   * Default value. This value is unused.
   */
  public const BLOCK_REASON_BLOCK_REASON_UNSPECIFIED = 'BLOCK_REASON_UNSPECIFIED';
  /**
   * Prompt was blocked due to safety reasons.
   */
  public const BLOCK_REASON_SAFETY = 'SAFETY';
  /**
   * Prompt was blocked due to unknown reasons.
   */
  public const BLOCK_REASON_OTHER = 'OTHER';
  /**
   * Prompt was blocked due to terms from the terminology blocklist.
   */
  public const BLOCK_REASON_BLOCKLIST = 'BLOCKLIST';
  /**
   * Prompt was blocked due to prohibited content.
   */
  public const BLOCK_REASON_PROHIBITED_CONTENT = 'PROHIBITED_CONTENT';
  /**
   * Prompt was blocked due to unsafe image content.
   */
  public const BLOCK_REASON_IMAGE_SAFETY = 'IMAGE_SAFETY';
  /**
   * Optional. If set, the input was blocked and no answers are returned.
   *
   * @var string
   */
  public $blockReason;
  /**
   * Optional. Optional message detailing the reason for blocking.
   *
   * @var string
   */
  public $blockReasonMessage;

  /**
   * Optional. If set, the input was blocked and no answers are returned.
   *
   * Accepted values: BLOCK_REASON_UNSPECIFIED, SAFETY, OTHER, BLOCKLIST,
   * PROHIBITED_CONTENT, IMAGE_SAFETY
   *
   * @param self::BLOCK_REASON_* $blockReason
   */
  public function setBlockReason($blockReason)
  {
    $this->blockReason = $blockReason;
  }
  /**
   * @return self::BLOCK_REASON_*
   */
  public function getBlockReason()
  {
    return $this->blockReason;
  }
  /**
   * Optional. Optional message detailing the reason for blocking.
   *
   * @param string $blockReasonMessage
   */
  public function setBlockReasonMessage($blockReasonMessage)
  {
    $this->blockReasonMessage = $blockReasonMessage;
  }
  /**
   * @return string
   */
  public function getBlockReasonMessage()
  {
    return $this->blockReasonMessage;
  }
}

// Adding a class alias for backwards compatibility with the previous class name.
class_alias(GenaiVertexV1CreateDecisionResponsePromptFeedback::class, 'Google_Service_Aiplatform_GenaiVertexV1CreateDecisionResponsePromptFeedback');
