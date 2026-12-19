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

class GenaiVertexV1CreateDecisionResponseChoiceAnswer extends \Google\Model
{
  /**
   * Required. Output only. The option ID with the highest probability.
   *
   * @var string
   */
  public $choice;
  /**
   * Required. Output only. Closed-world normalized probability in `[0, 1]` for
   * each option ID.
   *
   * @var []
   */
  public $probabilities;

  /**
   * Required. Output only. The option ID with the highest probability.
   *
   * @param string $choice
   */
  public function setChoice($choice)
  {
    $this->choice = $choice;
  }
  /**
   * @return string
   */
  public function getChoice()
  {
    return $this->choice;
  }
  public function setProbabilities($probabilities)
  {
    $this->probabilities = $probabilities;
  }
  public function getProbabilities()
  {
    return $this->probabilities;
  }
}

// Adding a class alias for backwards compatibility with the previous class name.
class_alias(GenaiVertexV1CreateDecisionResponseChoiceAnswer::class, 'Google_Service_Aiplatform_GenaiVertexV1CreateDecisionResponseChoiceAnswer');
