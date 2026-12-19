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

class GenaiVertexV1CreateDecisionRequestNoulQuestionCriteria extends \Google\Model
{
  /**
   * Optional. Optional criteria or description for the `false` outcome.
   *
   * @var string
   */
  public $falseDescription;
  /**
   * Optional. Optional criteria or description for the `true` outcome.
   *
   * @var string
   */
  public $trueDescription;

  /**
   * Optional. Optional criteria or description for the `false` outcome.
   *
   * @param string $falseDescription
   */
  public function setFalseDescription($falseDescription)
  {
    $this->falseDescription = $falseDescription;
  }
  /**
   * @return string
   */
  public function getFalseDescription()
  {
    return $this->falseDescription;
  }
  /**
   * Optional. Optional criteria or description for the `true` outcome.
   *
   * @param string $trueDescription
   */
  public function setTrueDescription($trueDescription)
  {
    $this->trueDescription = $trueDescription;
  }
  /**
   * @return string
   */
  public function getTrueDescription()
  {
    return $this->trueDescription;
  }
}

// Adding a class alias for backwards compatibility with the previous class name.
class_alias(GenaiVertexV1CreateDecisionRequestNoulQuestionCriteria::class, 'Google_Service_Aiplatform_GenaiVertexV1CreateDecisionRequestNoulQuestionCriteria');
