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

class GenaiVertexV1CreateDecisionResponseScoreAnswer extends \Google\Model
{
  /**
   * Required. Output only. Rubric description for each non-empty 0-based level
   * index.
   *
   * @var string[]
   */
  public $legend;
  /**
   * Required. Output only. Closed-world normalized probability in `[0, 1]` for
   * each 0-based level index.
   *
   * @var []
   */
  public $probabilities;
  /**
   * Required. Output only. Probability-weighted expected score (`sum_k k *
   * probability_k`).
   *
   * @var 
   */
  public $score;

  /**
   * Required. Output only. Rubric description for each non-empty 0-based level
   * index.
   *
   * @param string[] $legend
   */
  public function setLegend($legend)
  {
    $this->legend = $legend;
  }
  /**
   * @return string[]
   */
  public function getLegend()
  {
    return $this->legend;
  }
  public function setProbabilities($probabilities)
  {
    $this->probabilities = $probabilities;
  }
  public function getProbabilities()
  {
    return $this->probabilities;
  }
  public function setScore($score)
  {
    $this->score = $score;
  }
  public function getScore()
  {
    return $this->score;
  }
}

// Adding a class alias for backwards compatibility with the previous class name.
class_alias(GenaiVertexV1CreateDecisionResponseScoreAnswer::class, 'Google_Service_Aiplatform_GenaiVertexV1CreateDecisionResponseScoreAnswer');
