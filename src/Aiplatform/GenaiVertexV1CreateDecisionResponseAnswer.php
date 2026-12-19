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

class GenaiVertexV1CreateDecisionResponseAnswer extends \Google\Model
{
  protected $choiceType = GenaiVertexV1CreateDecisionResponseChoiceAnswer::class;
  protected $choiceDataType = '';
  /**
   * Required. Output only. Closed-world confidence score in `[0, 1]`, equal to
   * the calibrated probability of the winning outcome: - `NoulAnswer`:
   * `max(noul, 1 - noul)` - `ChoiceAnswer`: `p_max` (the probability of
   * `choice`) - `ScoreAnswer`: `p_max` (the highest probability in
   * `probabilities`).
   *
   * @var 
   */
  public $confidence;
  protected $noulType = GenaiVertexV1CreateDecisionResponseNoulAnswer::class;
  protected $noulDataType = '';
  protected $scoreType = GenaiVertexV1CreateDecisionResponseScoreAnswer::class;
  protected $scoreDataType = '';

  /**
   * Populated when the question was a `ChoiceQuestion`.
   *
   * @param GenaiVertexV1CreateDecisionResponseChoiceAnswer $choice
   */
  public function setChoice(GenaiVertexV1CreateDecisionResponseChoiceAnswer $choice)
  {
    $this->choice = $choice;
  }
  /**
   * @return GenaiVertexV1CreateDecisionResponseChoiceAnswer
   */
  public function getChoice()
  {
    return $this->choice;
  }
  public function setConfidence($confidence)
  {
    $this->confidence = $confidence;
  }
  public function getConfidence()
  {
    return $this->confidence;
  }
  /**
   * Populated when the question was a `NoulQuestion`.
   *
   * @param GenaiVertexV1CreateDecisionResponseNoulAnswer $noul
   */
  public function setNoul(GenaiVertexV1CreateDecisionResponseNoulAnswer $noul)
  {
    $this->noul = $noul;
  }
  /**
   * @return GenaiVertexV1CreateDecisionResponseNoulAnswer
   */
  public function getNoul()
  {
    return $this->noul;
  }
  /**
   * Populated when the question was a `ScoreQuestion`.
   *
   * @param GenaiVertexV1CreateDecisionResponseScoreAnswer $score
   */
  public function setScore(GenaiVertexV1CreateDecisionResponseScoreAnswer $score)
  {
    $this->score = $score;
  }
  /**
   * @return GenaiVertexV1CreateDecisionResponseScoreAnswer
   */
  public function getScore()
  {
    return $this->score;
  }
}

// Adding a class alias for backwards compatibility with the previous class name.
class_alias(GenaiVertexV1CreateDecisionResponseAnswer::class, 'Google_Service_Aiplatform_GenaiVertexV1CreateDecisionResponseAnswer');
