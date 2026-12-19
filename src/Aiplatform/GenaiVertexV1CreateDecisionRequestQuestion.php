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

class GenaiVertexV1CreateDecisionRequestQuestion extends \Google\Collection
{
  protected $collection_key = 'instructions';
  protected $choiceType = GenaiVertexV1CreateDecisionRequestChoiceQuestion::class;
  protected $choiceDataType = '';
  protected $instructionsType = GenaiVertexV1Content::class;
  protected $instructionsDataType = 'array';
  protected $noulType = GenaiVertexV1CreateDecisionRequestNoulQuestion::class;
  protected $noulDataType = '';
  protected $scoreType = GenaiVertexV1CreateDecisionRequestScoreQuestion::class;
  protected $scoreDataType = '';

  /**
   * Populated when asking a single-select categorical question.
   *
   * @param GenaiVertexV1CreateDecisionRequestChoiceQuestion $choice
   */
  public function setChoice(GenaiVertexV1CreateDecisionRequestChoiceQuestion $choice)
  {
    $this->choice = $choice;
  }
  /**
   * @return GenaiVertexV1CreateDecisionRequestChoiceQuestion
   */
  public function getChoice()
  {
    return $this->choice;
  }
  /**
   * Required. Human-readable decision guidelines, rubrics, or criteria
   * evaluated against the shared `input`. At least one content block is
   * required.
   *
   * @param GenaiVertexV1Content[] $instructions
   */
  public function setInstructions($instructions)
  {
    $this->instructions = $instructions;
  }
  /**
   * @return GenaiVertexV1Content[]
   */
  public function getInstructions()
  {
    return $this->instructions;
  }
  /**
   * Populated when asking a binary (true / false) question.
   *
   * @param GenaiVertexV1CreateDecisionRequestNoulQuestion $noul
   */
  public function setNoul(GenaiVertexV1CreateDecisionRequestNoulQuestion $noul)
  {
    $this->noul = $noul;
  }
  /**
   * @return GenaiVertexV1CreateDecisionRequestNoulQuestion
   */
  public function getNoul()
  {
    return $this->noul;
  }
  /**
   * Populated when asking a quantitative rubric scoring question.
   *
   * @param GenaiVertexV1CreateDecisionRequestScoreQuestion $score
   */
  public function setScore(GenaiVertexV1CreateDecisionRequestScoreQuestion $score)
  {
    $this->score = $score;
  }
  /**
   * @return GenaiVertexV1CreateDecisionRequestScoreQuestion
   */
  public function getScore()
  {
    return $this->score;
  }
}

// Adding a class alias for backwards compatibility with the previous class name.
class_alias(GenaiVertexV1CreateDecisionRequestQuestion::class, 'Google_Service_Aiplatform_GenaiVertexV1CreateDecisionRequestQuestion');
