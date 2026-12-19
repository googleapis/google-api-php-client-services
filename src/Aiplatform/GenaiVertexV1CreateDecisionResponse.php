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

class GenaiVertexV1CreateDecisionResponse extends \Google\Model
{
  protected $answersType = GenaiVertexV1CreateDecisionResponseAnswer::class;
  protected $answersDataType = 'map';
  protected $promptFeedbackType = GenaiVertexV1CreateDecisionResponsePromptFeedback::class;
  protected $promptFeedbackDataType = '';
  protected $usageType = GenaiVertexV1InteractionUsage::class;
  protected $usageDataType = '';

  /**
   * Output only. Decision answers keyed by the question identifiers from
   * `CreateDecisionRequest.questions`.
   *
   * @param GenaiVertexV1CreateDecisionResponseAnswer[] $answers
   */
  public function setAnswers($answers)
  {
    $this->answers = $answers;
  }
  /**
   * @return GenaiVertexV1CreateDecisionResponseAnswer[]
   */
  public function getAnswers()
  {
    return $this->answers;
  }
  /**
   * Output only. Feedback from input content filters. If
   * `prompt_feedback.block_reason` is set, the prompt (`input` and question
   * text) was blocked by the input policy, no decisions were evaluated, and
   * `answers` is empty.
   *
   * @param GenaiVertexV1CreateDecisionResponsePromptFeedback $promptFeedback
   */
  public function setPromptFeedback(GenaiVertexV1CreateDecisionResponsePromptFeedback $promptFeedback)
  {
    $this->promptFeedback = $promptFeedback;
  }
  /**
   * @return GenaiVertexV1CreateDecisionResponsePromptFeedback
   */
  public function getPromptFeedback()
  {
    return $this->promptFeedback;
  }
  /**
   * Output only. Token usage statistics for this decision evaluation request.
   *
   * @param GenaiVertexV1InteractionUsage $usage
   */
  public function setUsage(GenaiVertexV1InteractionUsage $usage)
  {
    $this->usage = $usage;
  }
  /**
   * @return GenaiVertexV1InteractionUsage
   */
  public function getUsage()
  {
    return $this->usage;
  }
}

// Adding a class alias for backwards compatibility with the previous class name.
class_alias(GenaiVertexV1CreateDecisionResponse::class, 'Google_Service_Aiplatform_GenaiVertexV1CreateDecisionResponse');
